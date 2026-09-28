<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\Dokumen;
use App\Models\FotoDokumentasi;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TahapDokumentasi;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use Tests\TestCase;

class KegiatanPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Kegiatan $kegiatan;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->firstOrFail();
        $this->kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::firstOrFail()->id,
            'nama_kegiatan' => 'Kegiatan Rahasia Uji PDF',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'anggaran' => 987654321,
            'created_by' => $this->user->id,
        ]);
    }

    public function test_view_and_download_pdf_contain_spj_before_vertical_documentation_without_changing_sources(): void
    {
        $jenisBelanja = JenisBelanja::create([
            'kode_jenis_belanja' => '5.2.1.99',
            'nama_jenis_belanja' => 'Belanja PDF Test',
        ]);
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
        $checklistSatu = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Checklist rahasia',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);
        $checklistDua = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Checklist kedua',
            'is_wajib' => false,
            'is_lengkap' => false,
        ]);

        $dokumenPdfPath = 'dokumen-spj/dokumen-utama.pdf';
        $dokumenImagePath = 'dokumen-spj/lampiran.jpg';
        $pdfOriginal = $this->sourcePdf(['SPJ_FIRST_PAGE', 'SPJ_SECOND_PAGE']);
        $imageOriginal = UploadedFile::fake()->image('lampiran.jpg')->getContent();
        Storage::disk('local')->put($dokumenPdfPath, $pdfOriginal);
        Storage::disk('local')->put($dokumenImagePath, $imageOriginal);

        Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $checklistSatu->id,
            'nama_file_original' => 'dokumen-utama.pdf',
            'storage_path' => $dokumenPdfPath,
            'mime_type' => 'application/pdf',
            'file_size' => strlen($pdfOriginal),
        ]);
        Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $checklistDua->id,
            'nama_file_original' => 'lampiran.jpg',
            'storage_path' => $dokumenImagePath,
            'mime_type' => 'image/jpeg',
            'file_size' => strlen($imageOriginal),
        ]);

        $tahapAwal = TahapDokumentasi::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Tahap Awal',
        ]);
        $pelaksanaan = TahapDokumentasi::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Pelaksanaan',
        ]);

        $fotoPertama = UploadedFile::fake()->image('foto-awal.jpg')->getContent();
        $fotoKedua = UploadedFile::fake()->image('foto-pelaksanaan.png')->getContent();
        Storage::disk('local')->put('foto-dokumentasi/foto-awal.jpg', $fotoPertama);
        Storage::disk('local')->put('foto-dokumentasi/foto-pelaksanaan.png', $fotoKedua);
        FotoDokumentasi::create([
            'tahap_id' => $tahapAwal->id,
            'nama_file_original' => 'foto-awal.jpg',
            'storage_path' => 'foto-dokumentasi/foto-awal.jpg',
            'file_size' => strlen($fotoPertama),
            'uploaded_by' => $this->user->id,
            'progress_percentage' => 25,
            'keterangan' => 'PHOTO_FIRST_CAPTION',
        ]);
        FotoDokumentasi::create([
            'tahap_id' => $pelaksanaan->id,
            'nama_file_original' => 'foto-pelaksanaan.png',
            'storage_path' => 'foto-dokumentasi/foto-pelaksanaan.png',
            'file_size' => strlen($fotoKedua),
            'uploaded_by' => $this->user->id,
            'progress_percentage' => 75,
            'keterangan' => 'PHOTO_SECOND_CAPTION',
        ]);

        $view = $this->actingAs($this->user)->get(route('kegiatan.pdf-keseluruhan.view', $this->kegiatan));
        $download = $this->get(route('kegiatan.pdf-keseluruhan.download', $this->kegiatan));

        $view->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $download->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline;', $view->headers->get('Content-Disposition'));
        $this->assertStringContainsString('attachment;', $download->headers->get('Content-Disposition'));

        $pdfContent = $view->getContent();
        $pageStreams = $this->pageStreamsInOrder($pdfContent);
        $this->assertCount(5, $pageStreams);
        $this->assertStringNotContainsString('PHOTO_FIRST_CAPTION', implode('', array_slice($pageStreams, 0, 3)));
        $this->assertStringContainsString('PHOTO_FIRST_CAPTION', $pageStreams[3]);
        $this->assertStringContainsString('PHOTO_SECOND_CAPTION', $pageStreams[4]);
        $this->assertStringContainsString('Tahap Awal', $pdfContent);
        $this->assertStringContainsString('Progress: 25%', $pdfContent);
        $this->assertStringContainsString('Pelaksanaan', $pdfContent);
        $this->assertStringContainsString('Progress: 75%', $pdfContent);
        $this->assertStringNotContainsString('Kegiatan Rahasia Uji PDF', $pdfContent);
        $this->assertStringNotContainsString('987654321', $pdfContent);
        $this->assertStringNotContainsString('Checklist rahasia', $pdfContent);

        $this->assertSame(
            preg_replace('/\/CreationDate \(D:\d+\)/', '/CreationDate (D:normalized)', $view->getContent()),
            preg_replace('/\/CreationDate \(D:\d+\)/', '/CreationDate (D:normalized)', $download->getContent())
        );
        $this->assertSame($pdfOriginal, Storage::disk('local')->get($dokumenPdfPath));
        $this->assertSame($imageOriginal, Storage::disk('local')->get($dokumenImagePath));
        $this->assertSame($fotoPertama, Storage::disk('local')->get('foto-dokumentasi/foto-awal.jpg'));
        $this->assertSame($fotoKedua, Storage::disk('local')->get('foto-dokumentasi/foto-pelaksanaan.png'));
        $this->assertSame(5, $this->pageCount($pdfContent));
    }

    public function test_guest_cannot_view_or_download_combined_pdf(): void
    {
        $this->get(route('kegiatan.pdf-keseluruhan.view', $this->kegiatan))->assertRedirect('/login');
        $this->get(route('kegiatan.pdf-keseluruhan.download', $this->kegiatan))->assertRedirect('/login');
    }

    public function test_detail_kegiatan_shows_both_combined_pdf_actions(): void
    {
        $response = $this->actingAs($this->user)->get(route('kegiatan.show', $this->kegiatan));

        $response->assertOk();
        $response->assertSee('Lihat Keseluruhan');
        $response->assertSee('Download Keseluruhan');
    }

    public function test_combined_pdf_does_not_include_files_from_another_activity(): void
    {
        $otherKegiatan = Kegiatan::create([
            'bidang_id' => $this->kegiatan->bidang_id,
            'nama_kegiatan' => 'Kegiatan Lain',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
        $path = 'dokumen-spj/kegiatan-lain.pdf';
        Storage::disk('local')->put($path, $this->sourcePdf(['OTHER_ACTIVITY_PRIVATE_MARKER']));
        Dokumen::create([
            'kegiatan_id' => $otherKegiatan->id,
            'nama_file_original' => 'kegiatan-lain.pdf',
            'storage_path' => $path,
            'mime_type' => 'application/pdf',
        ]);

        $response = $this->actingAs($this->user)->get(route('kegiatan.pdf-keseluruhan.view', $this->kegiatan));

        $response->assertOk();
        $this->assertStringNotContainsString('OTHER_ACTIVITY_PRIVATE_MARKER', $response->getContent());
    }

    public function test_activity_title_is_not_rendered_as_documentation_stage_label(): void
    {
        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Label ' . $this->kegiatan->nama_kegiatan,
        ]);
        $image = UploadedFile::fake()->image('foto.jpg')->getContent();
        Storage::disk('local')->put('foto-dokumentasi/foto.jpg', $image);
        FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => 'foto.jpg',
            'storage_path' => 'foto-dokumentasi/foto.jpg',
            'uploaded_by' => $this->user->id,
            'progress_percentage' => 35,
        ]);

        $response = $this->actingAs($this->user)->get(route('kegiatan.pdf-keseluruhan.view', $this->kegiatan));

        $response->assertOk();
        $this->assertStringNotContainsString($this->kegiatan->nama_kegiatan, $response->getContent());
        $this->assertStringContainsString('Progress: 35%', $response->getContent());
    }

    private function sourcePdf(array $pageTexts): string
    {
        $pdf = new \FPDF();
        $pdf->SetCompression(false);
        foreach ($pageTexts as $pageText) {
            $pdf->AddPage();
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, $pageText);
        }

        return $pdf->Output('S');
    }

    private function pageCount(string $content): int
    {
        $path = tempnam(sys_get_temp_dir(), 'combined-pdf-');
        file_put_contents($path, $content);

        try {
            return (new Fpdi())->setSourceFile($path);
        } finally {
            @unlink($path);
        }
    }

    private function pageStreamsInOrder(string $content): array
    {
        preg_match('/\/Type\s*\/Pages\b.*?\/Kids\s*\[([^\]]*)\]/s', $content, $pagesMatch);
        preg_match_all('/(\d+)\s+0\s+R/', $pagesMatch[1] ?? '', $pageReferences);

        $streams = [];
        foreach ($pageReferences[1] ?? [] as $pageId) {
            preg_match('/' . $pageId . '\s+0\s+obj(.*?)endobj/s', $content, $pageObject);
            preg_match('/\/Contents\s+(\d+)\s+0\s+R/', $pageObject[1] ?? '', $contentReference);
            preg_match('/' . ($contentReference[1] ?? '0') . '\s+0\s+obj.*?stream\r?\n(.*?)\r?\nendstream/s', $content, $stream);
            $streams[] = $stream[1] ?? '';
        }

        return $streams;
    }
}
