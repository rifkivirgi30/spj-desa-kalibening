<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\FotoTahapKegiatan;
use App\Models\Kegiatan;
use App\Models\TahapKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    private Kegiatan $kegiatan;
    private TahapKegiatan $tahap;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $bidang = Bidang::firstOrCreate(['nama_bidang' => 'Pelaksanaan Pembangunan']);
        $this->kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Jalan Uji',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'pagu_anggaran' => 1000000,
        ]);
        $this->tahap = TahapKegiatan::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nomor_tahapan' => 1,
            'tanggal' => '2026-01-01',
        ]);
    }

    private function photo(string $name): UploadedFile
    {
        return UploadedFile::fake()->image($name, 80, 60);
    }

    public function test_multiple_photos_are_saved_as_uploaded_and_metadata_matches_storage(): void
    {
        $first = $this->photo('sudut-depan.jpg');
        $second = $this->photo('sudut-samping.png');
        $expectedContents = [
            $first->getClientOriginalName() => file_get_contents($first->getPathname()),
            $second->getClientOriginalName() => file_get_contents($second->getPathname()),
        ];

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->post(route('tahapan-spj.photo.store', [$this->kegiatan, $this->tahap]), [
                'foto_files' => [$first, $second],
                'progres_fisik' => 25,
            ])->assertSessionHas('status');

        $photos = FotoTahapKegiatan::where('tahapan_kegiatan_id', $this->tahap->id)->get();
        $this->assertCount(2, $photos);
        $this->assertSame(25, $this->tahap->fresh()->progres_fisik);
        foreach ($photos as $photo) {
            Storage::disk('local')->assertExists($photo->lokasi_penyimpanan);
            $this->assertSame($expectedContents[$photo->nama_file], Storage::disk('local')->get($photo->lokasi_penyimpanan));
            $this->assertSame(Storage::disk('local')->size($photo->lokasi_penyimpanan), $photo->ukuran_file);
        }
    }

    public function test_a_database_failure_during_a_multi_photo_upload_rolls_back_rows_and_all_uploaded_files(): void
    {
        $createdCount = 0;
        Event::listen('eloquent.creating: '.FotoTahapKegiatan::class, function () use (&$createdCount): void {
            $createdCount++;
            if ($createdCount === 2) {
                throw new \RuntimeException('Simulated second photo database failure.');
            }
        });

        $this->withoutExceptionHandling();
        try {
            $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
                ->post(route('tahapan-spj.photo.store', [$this->kegiatan, $this->tahap]), [
                    'foto_files' => [$this->photo('pertama.jpg'), $this->photo('kedua.jpg')],
                ]);
            $this->fail('The simulated database failure should be raised.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated second photo database failure.', $exception->getMessage());
        }

        $this->assertDatabaseCount('foto_kegiatan', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('foto-tahapan/'.$this->kegiatan->id.'/'.$this->tahap->id));
    }

    public function test_photo_upload_is_limited_to_nine_photos_per_request(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->post(route('tahapan-spj.photo.store', [$this->kegiatan, $this->tahap]), [
                'foto_files' => array_map(fn (int $number) => $this->photo("foto-{$number}.jpg"), range(1, 10)),
            ])
            ->assertSessionHasErrors('foto_files');

        $this->assertDatabaseCount('foto_kegiatan', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('foto-tahapan/'.$this->kegiatan->id.'/'.$this->tahap->id));
    }

    public function test_replacing_a_photo_stores_the_original_bytes_and_removes_the_old_file(): void
    {
        $oldPath = 'foto-tahapan/'.$this->kegiatan->id.'/'.$this->tahap->id.'/old.jpg';
        Storage::disk('local')->put($oldPath, 'old-photo');
        $photo = FotoTahapKegiatan::create([
            'tahapan_kegiatan_id' => $this->tahap->id,
            'nama_file' => 'lama.jpg',
            'lokasi_penyimpanan' => $oldPath,
            'ukuran_file' => Storage::disk('local')->size($oldPath),
        ]);
        $replacement = $this->photo('pengganti.jpg');
        $originalBytes = file_get_contents($replacement->getPathname());

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->put(route('tahapan-spj.photo.replace', [$this->kegiatan, $this->tahap, $photo]), [
                'file_foto' => $replacement,
            ])->assertSessionHas('status');

        $photo->refresh();
        Storage::disk('local')->assertMissing($oldPath);
        $this->assertSame($originalBytes, Storage::disk('local')->get($photo->lokasi_penyimpanan));
        $this->assertSame(Storage::disk('local')->size($photo->lokasi_penyimpanan), $photo->ukuran_file);
    }
}
