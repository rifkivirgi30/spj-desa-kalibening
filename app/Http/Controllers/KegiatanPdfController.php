<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\TahapKegiatan;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;
use Throwable;

class KegiatanPdfController extends Controller
{
    private const MAX_COMBINED_SOURCE_BYTES = 50 * 1024 * 1024;

    private const MAX_COMBINED_PAGES = 200;

    public function viewReadyStages(Kegiatan $kegiatan): Response
    {
        abort_unless(auth()->user()?->hasRole('kepala_desa'), 403);
        return $this->readyStagesResponse($kegiatan, false);
    }

    public function downloadReadyStages(Kegiatan $kegiatan): Response
    {
        abort_unless(auth()->user()?->hasRole('kepala_desa'), 403);
        return $this->readyStagesResponse($kegiatan, true);
    }

    private function readyStagesResponse(Kegiatan $kegiatan, bool $download): Response
    {
        $kegiatan->load(['bidang', 'tahapKegiatans.jenisBelanjas.jenisBelanja', 'tahapKegiatans.dokumenSpj', 'tahapKegiatans.foto']);
        $construction = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
        $ready = $kegiatan->tahapKegiatans->filter(function (TahapKegiatan $stage) use ($construction) {
            if (!in_array($stage->status_persetujuan_kades, ['menunggu_persetujuan', 'disetujui'], true)) return false;

            $documents = $stage->dokumenSpj;
            $general = $documents->first();
            if (!$general || $general->status_validasi !== 'lolos_verifikasi') return false;
            if ($stage->jenisBelanjas->isNotEmpty() && !$stage->hasVerifiedSpjDocuments()) return false;
            return !$construction || $stage->foto->isNotEmpty();
        })->values();
        abort_if($ready->isEmpty(), 404, 'Belum ada paket tahap yang siap ditampilkan.');

        $documents = $ready->flatMap(fn (TahapKegiatan $stage) => $stage->spjDocuments()
            ->sortBy(fn ($document) => $document instanceof \App\Models\DokumenUmum ? '0' : '1-'.($document->jenisBelanja?->kode ?? '')))
            ->values();
        $photoStages = $ready->filter(fn (TahapKegiatan $stage) => $stage->foto->isNotEmpty())->values();
        $sourceBytes = $documents->sum('ukuran_file') + $photoStages->sum(fn (TahapKegiatan $stage) => $stage->foto->sum('ukuran_file'));
        if ($sourceBytes > self::MAX_COMBINED_SOURCE_BYTES) {
            return $this->pdfFailureResponse(
                $kegiatan,
                'PDF Gabungan tidak dapat dibuat karena total ukuran PDF dan foto dari tahap yang siap melebihi 50 MB. Kurangi ukuran berkas sumber atau jumlah foto, lalu coba lagi.',
                413,
            );
        }

        $pdf = new Fpdi();
        $pdf->SetAutoPageBreak(false);
        $pageCount = 0;
        foreach ($documents as $document) {
            abort_unless(Storage::disk('local')->exists($document->lokasi_penyimpanan), 404, 'Ada file PDF yang tidak ditemukan.');
            try {
                $pages = $pdf->setSourceFile(Storage::disk('local')->path($document->lokasi_penyimpanan));
            } catch (Throwable $exception) {
                Log::warning('PDF sumber gagal dibaca saat membuat PDF Gabungan.', [
                    'kegiatan_id' => $kegiatan->id,
                    'dokumen_id' => $document->id,
                    'nama_file' => $document->nama_file,
                    'exception' => $exception::class,
                    'message' => $exception->getMessage(),
                ]);
                return $this->pdfFailureResponse(
                    $kegiatan,
                    'PDF "'.$document->nama_file.'" tidak dapat dibaca untuk PDF Gabungan. Simpan ulang sebagai PDF standar atau pindai kembali, lalu unggah penggantinya.',
                    422,
                );
            }
            $pageCount += $pages;
            if ($pageCount > self::MAX_COMBINED_PAGES) {
                return $this->pdfFailureResponse(
                    $kegiatan,
                    'PDF Gabungan tidak dapat dibuat karena jumlah halaman PDF sumber melebihi batas 200 halaman. Kurangi jumlah halaman, lalu coba lagi.',
                    413,
                );
            }
            for ($page = 1; $page <= $pages; $page++) {
                try {
                    $template = $pdf->importPage($page);
                    $size = $pdf->getTemplateSize($template);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useImportedPage($template);
                } catch (Throwable $exception) {
                    Log::warning('Halaman PDF sumber gagal digabungkan.', [
                        'kegiatan_id' => $kegiatan->id,
                        'dokumen_id' => $document->id,
                        'nama_file' => $document->nama_file,
                        'halaman' => $page,
                        'exception' => $exception::class,
                        'message' => $exception->getMessage(),
                    ]);
                    return $this->pdfFailureResponse(
                        $kegiatan,
                        'Halaman '.$page.' pada PDF "'.$document->nama_file.'" tidak dapat digabungkan. Simpan ulang sebagai PDF standar atau pindai kembali, lalu unggah penggantinya.',
                        422,
                    );
                }
            }
        }

        foreach ($photoStages as $stage) {
            // Keep the usual three photos for a stage together on one page.
            // More than four photos continue on additional pages to preserve readability.
            foreach ($stage->foto->chunk(4) as $photoChunkIndex => $photoChunk) {
                $photos = collect();
                foreach ($photoChunk as $photo) {
                    abort_unless(Storage::disk('local')->exists($photo->lokasi_penyimpanan), 404, 'Ada foto dokumentasi yang tidak ditemukan.');
                    $path = Storage::disk('local')->path($photo->lokasi_penyimpanan);
                    $size = @getimagesize($path);
                    if (!$size || !in_array($size[2] ?? null, [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
                        return $this->pdfFailureResponse($kegiatan, 'Ada foto dokumentasi yang tidak valid dan tidak dapat dimasukkan ke PDF Gabungan.', 422);
                    }
                    if ($size[0] * $size[1] > 40_000_000) {
                        return $this->pdfFailureResponse($kegiatan, 'Resolusi foto terlalu tinggi untuk PDF Gabungan. Unggah foto dengan resolusi lebih rendah.', 422);
                    }

                    $photos->push(['path' => $path, 'width' => $size[0], 'height' => $size[1]]);
                }

                $pageCount++;
                if ($pageCount > self::MAX_COMBINED_PAGES) {
                    return $this->pdfFailureResponse(
                        $kegiatan,
                        'PDF Gabungan tidak dapat dibuat karena jumlah halaman foto melebihi batas 200 halaman. Kurangi jumlah foto, lalu coba lagi.',
                        413,
                    );
                }
                $pdf->AddPage('P', 'A4');
                $pdf->SetXY(10, 10);
                $pdf->SetFont('Arial', 'B', 14);
                $stageTitle = 'Tahap '.$stage->nomor_tahapan;
                if ($photoChunkIndex > 0) {
                    $stageTitle .= ' (lanjutan)';
                }
                $pdf->Cell(190, 8, $this->pdfText($stageTitle), 0, 1);
                $pdf->SetFont('Arial', '', 11);
                if ($stage->tanggal !== null) {
                    $pdf->Cell(190, 7, 'Tanggal: '.$stage->tanggal->format('d/m/Y'), 0, 1);
                }
                if ($stage->progres_fisik !== null) {
                    $pdf->Cell(190, 7, 'Progres fisik: '.$stage->progres_fisik.'%', 0, 1);
                }

                $galleryTop = $pdf->GetY() + 5;
                $galleryBottom = 287;
                $galleryWidth = 190;
                $columns = $photos->count() === 1 ? 1 : 2;
                $rows = (int) ceil($photos->count() / $columns);
                $gap = 6;
                $cellWidth = ($galleryWidth - ($gap * ($columns - 1))) / $columns;
                $cellHeight = ($galleryBottom - $galleryTop - ($gap * ($rows - 1))) / $rows;

                foreach ($photos as $index => $photo) {
                    $row = intdiv($index, $columns);
                    $column = $index % $columns;
                    // Center a lone item in the last row (for example photo 3 of 3).
                    if ($photos->count() % 2 === 1 && $row === $rows - 1 && $columns === 2) {
                        $column = 0;
                        $cellX = (210 - $cellWidth) / 2;
                    } else {
                        $cellX = 10 + ($column * ($cellWidth + $gap));
                    }
                    $cellY = $galleryTop + ($row * ($cellHeight + $gap));
                    $maxWidth = $cellWidth - 4;
                    $maxHeight = $cellHeight - 4;
                    $scale = min($maxWidth / $photo['width'], $maxHeight / $photo['height']);
                    $width = $photo['width'] * $scale;
                    $height = $photo['height'] * $scale;
                    $x = $cellX + (($cellWidth - $width) / 2);
                    $y = $cellY + (($cellHeight - $height) / 2);
                    $pdf->Image($photo['path'], $x, $y, $width, $height);
                }
            }
        }
        $activitySlug = Str::slug($kegiatan->nama_kegiatan) ?: 'kegiatan';
        $disposition = $download ? 'attachment' : 'inline';
        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition.'; filename="paket-spj-'.$activitySlug.'.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function pdfText(string $text): string
    {
        return iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text) ?: '';
    }

    private function pdfFailureResponse(Kegiatan $kegiatan, string $message, int $status): Response
    {
        return response()->view('kades.pdf-error', [
            'kegiatan' => $kegiatan,
            'message' => $message,
            'statusCode' => $status,
        ], $status, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

}
