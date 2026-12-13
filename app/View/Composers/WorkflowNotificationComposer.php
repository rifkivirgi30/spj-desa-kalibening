<?php

namespace App\View\Composers;

use App\Models\Kegiatan;
use App\Models\DokumenJenisBelanja;
use App\Models\User;
use App\Models\TahapKegiatan;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class WorkflowNotificationComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();
        $view->with('workflowNotifications', $user ? $this->forUser($user) : collect());
    }

    private function forUser(User $user): Collection
    {
        $kegiatans = Kegiatan::query()
            ->with([
                'bidang',
                'tahapKegiatans.jenisBelanjas.jenisBelanja',
                'tahapKegiatans.dokumenSpj',
                'tahapKegiatans.foto',
            ])
            ->where('status_arsip', false)
            ->get();

        $items = collect();

        foreach ($kegiatans as $kegiatan) {
            $requiresPhoto = str_contains(mb_strtolower((string) $kegiatan->bidang?->nama_bidang), 'pembangunan');

            foreach ($kegiatan->tahapKegiatans as $tahap) {
                $documents = $tahap->spjDocuments();

                if ($user->hasRole('perangkat_desa')) {
                    foreach ($documents->where('status_validasi', 'perlu_perbaikan') as $document) {
                        $items->push($this->item(
                            'Perbaikan berkas diminta Sekretaris Desa',
                            'Sekretaris Desa',
                            $kegiatan,
                            $tahap,
                            $this->documentLabel($document),
                            $document->catatan_validasi,
                            route('tahapan-spj.show', $kegiatan).'#tahap-'.$tahap->id
                        ));
                    }

                    if ($tahap->status_persetujuan_kades === 'perlu_perbaikan') {
                        $items->push($this->item(
                            'Perbaikan tahap diminta Kepala Desa',
                            'Kepala Desa',
                            $kegiatan,
                            $tahap,
                            'Paket SPJ Tahap '.$tahap->nomor_tahapan,
                            $tahap->catatan_kades,
                            route('tahapan-spj.show', $kegiatan).'#tahap-'.$tahap->id
                        ));
                    }
                }

                $pendingDocuments = $documents->where('status_validasi', 'menunggu_verifikasi')->values();
                if ($user->hasRole('sekretaris_desa')
                    && $tahap->hasCompleteSpjDocuments()
                    && $pendingDocuments->isNotEmpty()) {
                    $pendingNames = $pendingDocuments
                        ->map(fn ($document) => $this->documentLabel($document))
                        ->values();

                    $items->push($this->item(
                        'Berkas SPJ menunggu validasi',
                        'Perangkat Desa',
                        $kegiatan,
                        $tahap,
                        $pendingNames->take(3)->implode(', ').($pendingNames->count() > 3 ? ' dan lainnya' : ''),
                        null,
                        route('tahapan-spj.show', $kegiatan).'#tahap-'.$tahap->id
                    ));
                }

                $stageReadyForKades = $tahap->status_persetujuan_kades === 'menunggu_persetujuan'
                    && $tahap->hasVerifiedSpjDocuments()
                    && (! $requiresPhoto || $tahap->foto->isNotEmpty());

                if ($user->hasRole('perangkat_desa') && $stageReadyForKades) {
                    $items->push($this->item(
                        'Validasi Sekdes selesai; tahap diajukan kepada Kades',
                        'Sekretaris Desa',
                        $kegiatan,
                        $tahap,
                        'Paket SPJ Tahap '.$tahap->nomor_tahapan,
                        null,
                        route('tahapan-spj.show', $kegiatan).'#tahap-'.$tahap->id
                    ));
                }

                if ($user->hasRole('kepala_desa')
                    && $stageReadyForKades) {
                    $items->push($this->item(
                        'Paket tahap menunggu keputusan',
                        'Sekretaris Desa',
                        $kegiatan,
                        $tahap,
                        'PDF SPJ'.($requiresPhoto ? ' dan foto dokumentasi' : ''),
                        null,
                        route('kades.paket.show', $kegiatan).'#tahap-'.$tahap->id
                    ));
                }
            }

            if ($user->hasRole('perangkat_desa') && $kegiatan->canBeArchived()) {
                $items->push($this->item(
                    'Kegiatan siap diarsipkan',
                    'Kepala Desa',
                    $kegiatan,
                    null,
                    'Semua tahapan telah lolos validasi dan disetujui',
                    null,
                    route('tahapan-spj.show', $kegiatan).'#archive-ready'
                ));
            }
        }

        return $items->sortByDesc(fn (array $item) => $item['sort'])->take(8)->values();
    }

    private function item(
        string $title,
        string $source,
        Kegiatan $kegiatan,
        ?TahapKegiatan $tahap,
        ?string $file,
        ?string $note,
        string $url
    ): array {
        return [
            'title' => $title,
            'source' => $source,
            'kegiatan' => $kegiatan->nama_kegiatan,
            'tahap' => $tahap?->nomor_tahapan,
            'file' => $file,
            'note' => $note,
            'url' => $url,
            'sort' => $tahap?->tanggal?->timestamp ?? now()->timestamp,
        ];
    }

    private function documentLabel($document): string
    {
        if ($document instanceof DokumenJenisBelanja) {
            return ($document->jenisBelanja?->nama_jenis_belanja ?? 'Jenis belanja').': '.$document->nama_file;
        }

        return 'Dokumen Umum: '.$document->nama_file;
    }
}
