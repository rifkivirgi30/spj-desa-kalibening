<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Dokumen;
use App\Models\FotoDokumentasi;
use App\Models\TahapDokumentasi;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use setasign\Fpdi\Fpdi;
use Throwable;

class KegiatanPdfController extends Controller
{
    public function view(Kegiatan $kegiatan): Response
    {
        return $this->pdfResponse($kegiatan, false);
    }

    public function download(Kegiatan $kegiatan): Response
    {
        return $this->pdfResponse($kegiatan, true);
    }

    private function pdfResponse(Kegiatan $kegiatan, bool $download): Response
    {
        $kegiatan->load([
            'dokumens',
            'kegiatanJenisBelanjas.checklistKegiatans.dokumens',
            'tahapDokumentasis.fotoDokumentasis',
        ]);

        $pdf = new Fpdi();
        $pdf->SetCompression(false);

        try {
            foreach ($this->orderedDocuments($kegiatan) as $dokumen) {
                $path = Storage::disk('local')->path($dokumen->storage_path);
                if (!is_file($path)) {
                    abort(404, 'File Dokumen SPJ tidak ditemukan.');
                }

                $extension = strtolower(pathinfo($dokumen->nama_file_original, PATHINFO_EXTENSION));
                if ($extension === 'pdf') {
                    $pageCount = $pdf->setSourceFile($path);
                    for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
                        $template = $pdf->importPage($pageNumber);
                        $size = $pdf->getTemplateSize($template);
                        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                        $pdf->useTemplate($template);
                    }
                } elseif (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                    $this->appendImagePage($pdf, $path);
                } else {
                    abort(422, 'Format Dokumen SPJ tidak didukung untuk PDF gabungan.');
                }
            }

            foreach ($this->orderedPhotos($kegiatan) as [$stage, $foto]) {
                $path = Storage::disk('local')->path($foto->storage_path);
                if (!is_file($path)) {
                    abort(404, 'File dokumentasi kegiatan tidak ditemukan.');
                }

                $this->appendImagePage($pdf, $path, $stage, $foto);
            }
        } catch (Throwable $exception) {
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $exception;
            }

            report($exception);
            abort(422, 'Salah satu file tidak dapat diproses menjadi PDF gabungan. Periksa file Dokumen SPJ dan dokumentasi yang tersimpan.');
        }

        if ($pdf->PageNo() === 0) {
            $pdf->AddPage();
        }

        $filename = 'dokumen-spj-dan-dokumentasi.pdf';
        $disposition = $download ? 'attachment' : 'inline';

        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function orderedDocuments(Kegiatan $kegiatan): Collection
    {
        $ordered = collect();
        $includedIds = [];

        foreach ($kegiatan->kegiatanJenisBelanjas->sortBy('id') as $allocation) {
            foreach ($allocation->checklistKegiatans->sortBy('id') as $checklist) {
                foreach ($checklist->dokumens->sortBy('id') as $dokumen) {
                    $ordered->push($dokumen);
                    $includedIds[$dokumen->id] = true;
                }
            }
        }

        foreach ($kegiatan->dokumens->sortBy('id') as $dokumen) {
            if (!isset($includedIds[$dokumen->id])) {
                $ordered->push($dokumen);
            }
        }

        return $ordered;
    }

    private function orderedPhotos(Kegiatan $kegiatan): Collection
    {
        $normalize = static fn (string $value): string => preg_replace('/\s+/u', ' ', mb_strtolower(trim($value)));
        $activityName = $normalize($kegiatan->nama_kegiatan);
        $stages = $kegiatan->tahapDokumentasis->sort(function (TahapDokumentasi $left, TahapDokumentasi $right): int {
            return [$this->stageRank($left->nama_tahap), $left->id] <=> [$this->stageRank($right->nama_tahap), $right->id];
        });

        return $stages->flatMap(function (TahapDokumentasi $stage) use ($activityName, $normalize): Collection {
            $normalizedStage = $normalize($stage->nama_tahap);
            $label = $activityName !== '' && str_contains($normalizedStage, $activityName)
                ? null
                : match ($normalizedStage) {
                'tahap 1' => 'Tahap Awal',
                'tahap 2' => 'Pelaksanaan',
                'tahap 3' => 'Tahap Akhir',
                default => $stage->nama_tahap,
            };

            return $stage->fotoDokumentasis->sortBy('id')->map(fn (FotoDokumentasi $foto) => [$label, $foto]);
        })->values();
    }

    private function stageRank(string $name): int
    {
        return match (mb_strtolower(trim($name))) {
            'tahap awal', 'tahap 1' => 0,
            'pelaksanaan', 'tahap 2' => 1,
            'tahap akhir', 'tahap 3' => 2,
            default => 3,
        };
    }

    private function appendImagePage(Fpdi $pdf, string $path, ?string $stage = null, ?FotoDokumentasi $foto = null): void
    {
        $imageSize = @getimagesize($path);
        if ($imageSize === false || $imageSize[0] < 1 || $imageSize[1] < 1) {
            throw new InvalidArgumentException('Berkas gambar tidak dapat dibaca.');
        }

        $pdf->AddPage('P', 'A4');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->SetXY(10, 10);

        if ($foto) {
            if ($stage !== null) {
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->MultiCell(190, 8, $this->pdfText($stage));
            }
            $pdf->SetFont('Arial', '', 11);
            $pdf->Cell(190, 7, $this->pdfText('Progress: ' . ($foto->progress_percentage ?? 0) . '%'), 0, 1);

            if (filled($foto->keterangan)) {
                $pdf->SetFont('Arial', '', 10);
                $pdf->MultiCell(190, 5, $this->pdfText($foto->keterangan));
            }
        }

        $availableHeight = max(30, 277 - $pdf->GetY());
        $scale = min(190 / $imageSize[0], min(230, $availableHeight) / $imageSize[1]);
        $width = $imageSize[0] * $scale;
        $height = $imageSize[1] * $scale;
        $x = (210 - $width) / 2;
        $y = $pdf->GetY() + 3;

        $pdf->Image($path, $x, $y, $width, $height);
        $pdf->SetAutoPageBreak(false);
    }

    private function pdfText(string $text): string
    {
        return iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text) ?: '';
    }
}
