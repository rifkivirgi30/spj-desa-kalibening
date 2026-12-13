<?php

namespace App\Http\Controllers;

use App\Models\DokumenUmum;
use App\Models\FotoTahapKegiatan;
use App\Models\Kegiatan;
use App\Models\DokumenJenisBelanja;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use setasign\Fpdi\Fpdi;

class LaporanController extends Controller
{
    public function index(): View
    {
        $kegiatans = Kegiatan::with('bidang:bidang_id,nama_bidang')
            ->orderByDesc('tahun')
            ->orderBy('nama_kegiatan')
            ->get(['kegiatan_id', 'bidang_id', 'nama_kegiatan', 'tahun', 'tanggal_mulai', 'tanggal_selesai']);
        $activityOptions = $kegiatans->map(function (Kegiatan $kegiatan) {
            $months = [];
            $month = $kegiatan->tanggal_mulai->copy()->startOfMonth();
            $lastMonth = $kegiatan->tanggal_selesai->copy()->startOfMonth();

            while ($month->lessThanOrEqualTo($lastMonth)) {
                $months[] = $month->locale('id')->translatedFormat('F Y');
                $month->addMonth();
            }

            return [
                'id' => $kegiatan->id,
                'name' => $kegiatan->nama_kegiatan,
                'year' => $kegiatan->tahun,
                'field' => $kegiatan->bidang?->nama_bidang ?? 'Bidang tidak tersedia',
                'start' => $kegiatan->tanggal_mulai->format('d/m/Y'),
                'end' => $kegiatan->tanggal_selesai->format('d/m/Y'),
                'months' => $months,
            ];
        })->values();
        $availableYears = Kegiatan::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('laporan.index', compact('kegiatans', 'activityOptions', 'availableYears'));
    }

    public function activity(Request $request): View
    {
        $data = $request->validate(['kegiatan_id' => ['required', 'integer', 'exists:kegiatan,kegiatan_id']]);
        $report = $this->activityData(Kegiatan::findOrFail($data['kegiatan_id']));

        return view('laporan.activity', compact('report'));
    }

    public function downloadActivity(Request $request): Response
    {
        return $this->activityPdf($request, 'attachment');
    }

    public function viewActivityPdf(Request $request): Response
    {
        return $this->activityPdf($request, 'inline');
    }

    private function activityPdf(Request $request, string $disposition): Response
    {
        $data = $request->validate(['kegiatan_id' => ['required', 'integer', 'exists:kegiatan,kegiatan_id']]);
        $report = $this->activityData(Kegiatan::findOrFail($data['kegiatan_id']));
        $activityName = Str::slug($report['kegiatan']->nama_kegiatan) ?: 'kegiatan';

        return $this->pdfResponse(
            'Laporan Kegiatan: '.$report['kegiatan']->nama_kegiatan,
            'laporan-kegiatan-'.$activityName.'.pdf',
            $this->activityPdfSections($report),
            $disposition,
        );
    }

    public function monthly(Request $request): View
    {
        $data = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
        ]);
        $start = Carbon::create((int) $data['tahun'], (int) $data['bulan'], 1)->startOfMonth();
        $report = $this->periodData($start, $start->copy()->endOfMonth(), 'bulanan');

        return view('laporan.period', compact('report'));
    }

    public function downloadMonthly(Request $request): Response
    {
        return $this->monthlyPdf($request, 'attachment');
    }

    public function viewMonthlyPdf(Request $request): Response
    {
        return $this->monthlyPdf($request, 'inline');
    }

    private function monthlyPdf(Request $request, string $disposition): Response
    {
        $data = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
        ]);
        $start = Carbon::create((int) $data['tahun'], (int) $data['bulan'], 1)->startOfMonth();
        $report = $this->periodData($start, $start->copy()->endOfMonth(), 'bulanan');

        return $this->pdfResponse(
            'Laporan Bulanan '.$report['period_label'],
            'laporan-bulanan-'.$start->format('Y-m').'.pdf',
            $this->periodPdfSections($report),
            $disposition,
        );
    }

    public function annual(Request $request): View
    {
        $data = $request->validate(['tahun' => ['required', 'integer', 'between:2000,2100']]);
        $start = Carbon::create((int) $data['tahun'], 1, 1)->startOfYear();
        $report = $this->periodData($start, $start->copy()->endOfYear(), 'tahunan');

        return view('laporan.period', compact('report'));
    }

    public function downloadAnnual(Request $request): Response
    {
        return $this->annualPdf($request, 'attachment');
    }

    public function viewAnnualPdf(Request $request): Response
    {
        return $this->annualPdf($request, 'inline');
    }

    private function annualPdf(Request $request, string $disposition): Response
    {
        $data = $request->validate(['tahun' => ['required', 'integer', 'between:2000,2100']]);
        $start = Carbon::create((int) $data['tahun'], 1, 1)->startOfYear();
        $report = $this->periodData($start, $start->copy()->endOfYear(), 'tahunan');

        return $this->pdfResponse(
            'Laporan Tahunan '.$report['period_label'],
            'laporan-tahunan-'.$start->format('Y').'.pdf',
            $this->periodPdfSections($report),
            $disposition,
        );
    }

    private function activityData(Kegiatan $kegiatan): array
    {
        $kegiatan->load([
            'bidang',
            'tahapKegiatans.jenisBelanjas.jenisBelanja',
            'tahapKegiatans.dokumenSpj',
            'tahapKegiatans.foto',
        ]);

        $totalRealization = 0;
        $totalDocuments = 0;
        $requiresPhoto = str_contains(mb_strtolower($kegiatan->bidang->nama_bidang), 'pembangunan');
        $documentStatuses = ['lolos_verifikasi' => 0, 'menunggu_verifikasi' => 0, 'perlu_perbaikan' => 0];
        $stages = $kegiatan->tahapKegiatans->map(function ($stage) use (&$totalRealization, &$totalDocuments, &$documentStatuses, $requiresPhoto) {
            $expenseDocumentsVerified = $stage->jenisBelanjas->every(fn ($allocation) =>
                $allocation->nama_file !== null && $allocation->status_validasi === 'lolos_verifikasi'
            );
            $stageRealization = $expenseDocumentsVerified && $stage->status_persetujuan_kades === 'disetujui' && $stage->hasVerifiedSpjDocuments()
                ? (int) $stage->jenisBelanjas->sum('nominal_realisasi')
                : 0;
            $activeDocuments = $stage->spjDocuments();
            $totalRealization += $stageRealization;
            $totalDocuments += $activeDocuments->count();

            foreach ($activeDocuments as $document) {
                $documentStatuses[$document->status_validasi] = ($documentStatuses[$document->status_validasi] ?? 0) + 1;
            }

            return [
                'stage' => $stage,
                'realization' => $stageRealization,
                'expense_documents_verified' => $expenseDocumentsVerified,
                'kades_approval_status' => !$stage->hasVerifiedSpjDocuments()
                    ? 'Belum Lolos Validasi Sekdes'
                    : (($requiresPhoto && $stage->foto->isEmpty())
                        ? 'Menunggu Foto Dokumentasi'
                        : match ($stage->status_persetujuan_kades) {
                            'disetujui' => 'Disetujui Kades',
                            'perlu_perbaikan' => 'Perlu Perbaikan Kades',
                            default => 'Menunggu Verifikasi Kades',
                        }),
                'photo_count' => $stage->foto->count(),
                'documents' => $activeDocuments->sortBy(fn ($document) => $document instanceof \App\Models\DokumenUmum ? '0' : '1-'.($document->jenisBelanja?->kode ?? ''))->values(),
            ];
        });

        return [
            'kegiatan' => $kegiatan,
            'stages' => $stages,
            'total_realization' => $totalRealization,
            'remaining_budget' => (int) $kegiatan->pagu_anggaran - $totalRealization,
            'document_count' => $totalDocuments,
            'document_statuses' => $documentStatuses,
            'photo_count' => $kegiatan->tahapKegiatans->sum(fn ($stage) => $stage->foto->count()),
        ];
    }

    private function periodData(Carbon $start, Carbon $end, string $type): array
    {
        $completedActivities = Kegiatan::with('bidang')
            ->whereBetween('tanggal_selesai', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal_selesai')->orderBy('nama_kegiatan')->get();

        $allocations = DokumenJenisBelanja::with([
            'tahap.kegiatan.bidang', 'tahap.dokumenSpj', 'tahap.jenisBelanjas', 'jenisBelanja',
        ])
            ->whereHas('tahap', fn ($query) => $query
                ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                ->where('status_persetujuan_kades', 'disetujui'))
            ->whereNotNull('nama_file')
            ->where('status_validasi', 'lolos_verifikasi')
            ->get()
            ->filter(fn (DokumenJenisBelanja $allocation) =>
                $allocation->tahap !== null
                && $allocation->tahap->kegiatan !== null
                && $allocation->tahap->hasVerifiedSpjDocuments()
            )
            ->values();

        $stageSummaries = $allocations->groupBy('tahapan_kegiatan_id')->map(function ($items) {
            $stage = $items->first()->tahap;

            return [
                'stage' => $stage,
                'kegiatan' => $stage->kegiatan,
                'total' => (int) $items->sum('nominal_realisasi'),
                'allocations' => $items->sortBy(fn ($item) => $item->jenisBelanja?->kode ?? '')->values(),
            ];
        })->sortBy(fn ($item) => [$item['stage']->tanggal->format('Y-m-d'), $item['kegiatan']->nama_kegiatan, $item['stage']->nomor_tahapan])->values();

        $generalDocuments = DokumenUmum::query()
            ->whereHas('tahap', fn ($query) => $query->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]))
            ->get();
        $expenseDocuments = DokumenJenisBelanja::whereNotNull('nama_file')
            ->whereHas('tahap', fn ($query) => $query->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]))
            ->get();
        $documents = $generalDocuments->concat($expenseDocuments);
        $documentStatuses = [
            'lolos_verifikasi' => $documents->where('status_validasi', 'lolos_verifikasi')->count(),
            'menunggu_verifikasi' => $documents->where('status_validasi', 'menunggu_verifikasi')->count(),
            'perlu_perbaikan' => $documents->where('status_validasi', 'perlu_perbaikan')->count(),
        ];
        return [
            'type' => $type,
            'period_label' => $type === 'bulanan' ? $start->locale('id')->translatedFormat('F Y') : $start->format('Y'),
            'start' => $start,
            'end' => $end,
            'completed_activities' => $completedActivities,
            'activities_with_realization' => $stageSummaries->pluck('kegiatan.kegiatan_id')->unique()->count(),
            'stage_summaries' => $stageSummaries,
            'total_realization' => (int) $allocations->sum('nominal_realisasi'),
            'document_count' => $documents->count(),
            'document_statuses' => $documentStatuses,
            'photo_count' => FotoTahapKegiatan::whereHas('tahap', fn ($query) => $query->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]))->count(),
        ];
    }

    private function activityPdfSections(array $report): array
    {
        $kegiatan = $report['kegiatan'];
        $sections = [
            ['heading' => 'Informasi kegiatan', 'lines' => [
                'Nama: '.$kegiatan->nama_kegiatan,
                'Bidang: '.$kegiatan->bidang->nama_bidang,
                'Tahun anggaran: '.$kegiatan->tahun,
                'Periode: '.$kegiatan->tanggal_mulai->format('d/m/Y').' s.d. '.$kegiatan->tanggal_selesai->format('d/m/Y'),
                'Pagu anggaran: Rp '.number_format($kegiatan->pagu_anggaran, 0, ',', '.'),
                'Total realisasi yang disetujui Kades: Rp '.number_format($report['total_realization'], 0, ',', '.'),
                'Sisa pagu: Rp '.number_format($report['remaining_budget'], 0, ',', '.'),
                'Deskripsi: '.($kegiatan->deskripsi ?: 'Tidak ada deskripsi.'),
            ]],
            ['heading' => 'Ringkasan dokumen', 'lines' => [
                'Jumlah PDF SPJ: '.$report['document_count'],
                'Lolos validasi: '.($report['document_statuses']['lolos_verifikasi'] ?? 0),
                'Menunggu validasi: '.($report['document_statuses']['menunggu_verifikasi'] ?? 0),
                'Perlu perbaikan: '.($report['document_statuses']['perlu_perbaikan'] ?? 0),
                'Jumlah foto dokumentasi: '.$report['photo_count'],
            ]],
        ];

        foreach ($report['stages'] as $item) {
            $stage = $item['stage'];
            $lines = [
                'Tanggal: '.$stage->tanggal->format('d/m/Y'),
                'Progres fisik: '.($stage->progres_fisik === null ? 'Belum diisi' : $stage->progres_fisik.'%'),
                'Status persetujuan Kades: '.$item['kades_approval_status'],
            ];
            if ($stage->catatan_kades) {
                $lines[] = 'Catatan Kades: '.$stage->catatan_kades;
            }
            if (!$item['expense_documents_verified'] && $stage->jenisBelanjas->isNotEmpty()) {
                $lines[] = 'Satu atau lebih PDF jenis belanja belum lolos validasi Sekdes; nominal yang dicatat belum dihitung sebagai realisasi.';
            } elseif ($item['expense_documents_verified'] && $stage->status_persetujuan_kades !== 'disetujui' && $stage->jenisBelanjas->isNotEmpty()) {
                $lines[] = 'PDF jenis belanja telah lolos validasi Sekdes, tetapi tahap belum disetujui Kades; nominal belum dihitung sebagai realisasi.';
            }
            $lines[] = 'Foto dokumentasi: '.$item['photo_count'];
            $allocationRows = $stage->jenisBelanjas->map(fn ($allocation) => [
                $allocation->jenisBelanja?->kode ?? '-',
                $allocation->jenisBelanja?->nama_jenis_belanja ?? 'Jenis belanja',
                'Rp '.number_format($allocation->nominal_realisasi, 0, ',', '.'),
            ])->all();
            $sections[] = [
                'heading' => 'Tahap '.$stage->nomor_tahapan,
                'lines' => $lines,
                'table' => [
                    'headers' => ['Kode', 'Jenis Belanja', 'Nominal Dicatat'],
                    'widths' => [29, 105, 40],
                    'alignments' => ['L', 'L', 'R'],
                    'rows' => $allocationRows ?: [['-', 'Belum ada nominal jenis belanja.', '-']],
                ],
                'total' => ['Realisasi disetujui Kades', 'Rp '.number_format($item['realization'], 0, ',', '.')],
            ];

            $documentRows = $item['documents']->map(fn ($document) => [
                $document instanceof DokumenUmum
                    ? 'Dokumen Umum'
                    : 'PDF '.($document->jenisBelanja?->nama_jenis_belanja ?? 'Jenis Belanja'),
                $document->nama_file,
                str_replace('_', ' ', $document->status_validasi),
            ])->all();
            $sections[] = [
                'heading' => 'PDF SPJ - Tahap '.$stage->nomor_tahapan,
                'table' => [
                    'headers' => ['Jenis Dokumen', 'Nama File', 'Status Verifikasi'],
                    'widths' => [39, 94, 41],
                    'alignments' => ['L', 'L', 'L'],
                    'rows' => $documentRows ?: [['-', 'Belum ada PDF SPJ.', '-']],
                ],
            ];
        }

        return $sections;
    }

    private function periodPdfSections(array $report): array
    {
        $sections = [
            ['heading' => 'Ringkasan periode', 'lines' => [
                'Periode: '.$report['period_label'],
                'Kegiatan selesai: '.$report['completed_activities']->count(),
                'Kegiatan dengan realisasi: '.$report['activities_with_realization'],
                'Total realisasi disetujui: Rp '.number_format($report['total_realization'], 0, ',', '.'),
                'PDF SPJ: '.$report['document_count'].' (lolos '.$report['document_statuses']['lolos_verifikasi'].', menunggu '.$report['document_statuses']['menunggu_verifikasi'].', perlu perbaikan '.$report['document_statuses']['perlu_perbaikan'].')',
                'Foto dokumentasi: '.$report['photo_count'],
            ]],
            [
                'heading' => 'Kegiatan yang selesai pada periode ini',
                'table' => [
                    'headers' => ['Nama Kegiatan', 'Bidang', 'Tanggal Selesai'],
                    'widths' => [77, 64, 33],
                    'alignments' => ['L', 'L', 'C'],
                    'rows' => $report['completed_activities']->map(fn ($kegiatan) => [
                        $kegiatan->nama_kegiatan,
                        $kegiatan->bidang->nama_bidang,
                        $kegiatan->tanggal_selesai->format('d/m/Y'),
                    ])->all() ?: [['Tidak ada kegiatan yang selesai pada periode ini.', '', '']],
                ],
            ],
        ];

        foreach ($report['stage_summaries'] as $item) {
            $rows = [];
            foreach ($item['allocations'] as $allocation) {
                $jenis = $allocation->jenisBelanja;
                $rows[] = [
                    $jenis?->kode ?? '-',
                    $jenis?->nama_jenis_belanja ?? 'Jenis belanja',
                    'Rp '.number_format($allocation->nominal_realisasi, 0, ',', '.'),
                ];
            }
            $sections[] = [
                'heading' => $item['kegiatan']->nama_kegiatan.' - Tahap '.$item['stage']->nomor_tahapan,
                'lines' => ['Tanggal tahap: '.$item['stage']->tanggal->format('d/m/Y')],
                'table' => [
                    'headers' => ['Kode', 'Jenis Belanja', 'Nominal'],
                    'widths' => [29, 105, 40],
                    'alignments' => ['L', 'L', 'R'],
                    'rows' => $rows ?: [['-', 'Tidak ada rincian jenis belanja.', '-']],
                ],
                'total' => ['Total realisasi tahap', 'Rp '.number_format($item['total'], 0, ',', '.')],
            ];
        }

        if ($report['stage_summaries']->isEmpty()) {
            $sections[] = ['heading' => 'Rincian realisasi per kegiatan dan tahap', 'lines' => ['Belum ada realisasi yang disetujui pada periode ini.']];
        }

        return $sections;
    }

    private function pdfResponse(string $title, string $filename, array $sections, string $disposition = 'attachment'): Response
    {
        $pdf = new class extends Fpdi {
            public function Header(): void
            {
                $this->SetY(9);
                $this->SetFont('Arial', 'B', 10);
                $this->SetTextColor(24, 65, 43);
                $this->Cell(0, 5, 'PEMERINTAH DESA KALIBENING', 0, 1, 'C');
                $this->SetFont('Arial', '', 8);
                $this->SetTextColor(90, 100, 94);
                $this->Cell(0, 4, 'Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan', 0, 1, 'C');
                $this->SetDrawColor(24, 65, 43);
                $this->SetLineWidth(0.35);
                $this->Line(18, 21, 192, 21);
                $this->SetY(27);
            }

            public function Footer(): void
            {
                $this->SetY(-14);
                $this->SetDrawColor(210, 218, 213);
                $this->SetLineWidth(0.2);
                $this->Line(18, $this->GetY(), 192, $this->GetY());
                $this->SetY(-12);
                $this->SetFont('Arial', '', 8);
                $this->SetTextColor(100, 108, 103);
                $this->Cell(0, 6, 'Laporan SPJ Pemerintah Desa Kalibening  |  Halaman '.$this->PageNo().' dari {nb}', 0, 0, 'C');
            }
        };
        $pdf->AliasNbPages();
        $pdf->SetTitle($this->pdfText($title));
        $pdf->SetAuthor('Pemerintah Desa Kalibening');
        $pdf->SetMargins(18, 29, 18);
        $pdf->SetAutoPageBreak(true, 19);
        $pdf->AddPage();
        $pdf->SetY(31);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetTextColor(24, 65, 43);
        $pdf->MultiCell(0, 8, $this->pdfText($title), 0, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(90, 100, 94);
        $pdf->Cell(0, 6, $this->pdfText('Dokumen laporan yang dihasilkan dari sistem pengelolaan SPJ kegiatan'), 0, 1, 'C');
        $pdf->Ln(3);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(100, 108, 103);
        $pdf->Cell(0, 5, $this->pdfText('Tanggal dicetak: '.now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y')), 0, 1, 'R');
        $pdf->Ln(3);

        foreach ($sections as $section) {
            $pdf->SetFont('Arial', 'B', 10);
            $headingText = $this->pdfText($section['heading']);
            $headingLines = $this->wrapPdfText($pdf, $headingText, 170);
            $headingHeight = max(8, count($headingLines) * 5 + 2);
            $sectionHeight = $this->estimatePdfSectionHeight($pdf, $section, $headingHeight);
            if ($sectionHeight <= 249 && $pdf->GetY() + $sectionHeight > 276) {
                $pdf->AddPage();
            }
            $headingTop = $pdf->GetY();
            $pdf->SetFillColor(24, 65, 43);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->Rect(18, $headingTop, 174, $headingHeight, 'F');
            $pdf->SetXY(20, $headingTop + 1);
            $pdf->MultiCell(170, 5, $headingText, 0, 'L');
            $pdf->SetY($headingTop + $headingHeight);
            $pdf->Ln(1.5);
            $rowIndex = 0;
            foreach ($section['lines'] ?? [] as $line) {
                $this->renderPdfLine($pdf, (string) $line, $rowIndex);
            }
            if (isset($section['table'])) {
                $this->renderPdfTable($pdf, $section['table']);
            }
            if (isset($section['total'])) {
                $widths = $section['table']['widths'] ?? [134, 40];
                $this->renderPdfTotal($pdf, $section['total'][0], $section['total'][1], array_sum(array_slice($widths, 0, -1)), end($widths));
            }
            $pdf->Ln(3);
        }

        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition.'; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function estimatePdfSectionHeight(Fpdi $pdf, array $section, float $headingHeight): float
    {
        $height = $headingHeight + 4;
        $pdf->SetFont('Arial', '', 9);

        foreach ($section['lines'] ?? [] as $line) {
            $line = (string) $line;
            $separator = strpos($line, ': ');
            if ($separator !== false && $separator > 0 && $separator <= 58) {
                $label = $this->pdfText(trim(substr($line, 0, $separator)));
                $value = $this->pdfText(trim(substr($line, $separator + 2)));
                $height += max(
                    10,
                    max(
                        count($this->wrapPdfText($pdf, $label, 46)),
                        count($this->wrapPdfText($pdf, $value, 114)),
                    ) * 5.2 + 4,
                );
            } else {
                $height += count($this->wrapPdfText($pdf, $this->pdfText('- '.$line), 171)) * 5.2;
            }
        }

        if (isset($section['table'])) {
            $table = $section['table'];
            $height += 9;
            $pdf->SetFont('Arial', '', 9);
            foreach ($table['rows'] as $row) {
                $maxLines = 1;
                foreach ($row as $index => $value) {
                    $maxLines = max($maxLines, count($this->wrapPdfText(
                        $pdf,
                        $this->pdfText((string) $value),
                        $table['widths'][$index] - 8,
                    )));
                }
                $height += max(10, $maxLines * 5.2 + 4);
            }
        }

        if (isset($section['total'])) {
            $height += 9;
        }

        return $height + 3;
    }

    private function renderPdfLine(Fpdi $pdf, string $line, int &$rowIndex): void
    {
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(42, 48, 44);
        $separator = strpos($line, ': ');

        if ($separator !== false && $separator > 0 && $separator <= 58) {
            $label = trim(substr($line, 0, $separator));
            $value = trim(substr($line, $separator + 2));
            $left = 18;
            $labelWidth = 53;
            $valueWidth = 121;
            $wrappedLabel = $this->wrapPdfText($pdf, $this->pdfText($label), $labelWidth - 7);
            $wrappedLines = $this->wrapPdfText($pdf, $this->pdfText($value), $valueWidth - 7);
            $rowHeight = max(10, max(count($wrappedLabel), count($wrappedLines)) * 5.2 + 4);

            if ($pdf->GetY() + $rowHeight > 276) {
                $pdf->AddPage();
            }

            $top = $pdf->GetY();
            if ($rowIndex % 2 === 0) {
                $valueFill = [248, 250, 248];
            } else {
                $valueFill = [255, 255, 255];
            }
            $pdf->SetDrawColor(211, 220, 214);
            $pdf->SetFillColor(238, 244, 240);
            $pdf->Rect($left, $top, $labelWidth, $rowHeight, 'DF');
            $pdf->SetFillColor(...$valueFill);
            $pdf->Rect($left + $labelWidth, $top, $valueWidth, $rowHeight, 'DF');

            $pdf->SetXY($left + 3, $top + 2);
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->MultiCell($labelWidth - 7, 5.2, $this->pdfText($label), 0, 'L');
            $pdf->SetXY($left + $labelWidth + 3, $top + 2);
            $pdf->SetFont('Arial', '', 8.5);
            $pdf->MultiCell($valueWidth - 7, 5.2, $this->pdfText($value), 0, 'L');
            $pdf->SetY($top + $rowHeight);
            $rowIndex++;

            return;
        }

        if ($pdf->GetY() > 276) {
            $pdf->AddPage();
        }
        $pdf->SetX(21);
        $pdf->MultiCell(171, 5.2, $this->pdfText('- '.$line), 0, 'L');
    }

    private function renderPdfTable(Fpdi $pdf, array $table): void
    {
        $headers = $table['headers'];
        $widths = $table['widths'];
        $alignments = $table['alignments'] ?? array_fill(0, count($headers), 'L');
        $drawHeader = function () use ($pdf, $headers, $widths, $alignments): void {
            $top = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->SetFillColor(231, 239, 234);
            $pdf->SetTextColor(24, 65, 43);
            $pdf->SetDrawColor(205, 217, 209);
            $x = 18;
            foreach ($headers as $index => $header) {
                $pdf->Rect($x, $top, $widths[$index], 9, 'DF');
                $pdf->SetXY($x + 3, $top + 2);
                $pdf->Cell($widths[$index] - 8, 5, $this->pdfText($header), 0, 0, $alignments[$index] ?? 'L');
                $x += $widths[$index];
            }
            $pdf->SetY($top + 9);
        };

        $rows = $table['rows'];
        $firstRowHeight = 10;
        if ($rows !== []) {
            $pdf->SetFont('Arial', '', 9);
            $maxLines = 1;
            foreach ($rows[0] as $index => $value) {
                $maxLines = max($maxLines, count($this->wrapPdfText(
                    $pdf,
                    $this->pdfText((string) $value),
                    $widths[$index] - 8,
                )));
            }
            $firstRowHeight = max(10, $maxLines * 5.2 + 4);
        }
        if ($pdf->GetY() + 9 + $firstRowHeight > 276) {
            $pdf->AddPage();
        }

        $drawHeader();
        foreach ($rows as $rowIndex => $row) {
            $wrappedCells = [];
            $maxLines = 1;
            $pdf->SetFont('Arial', '', 9);
            foreach ($row as $index => $value) {
                $wrappedCells[$index] = $this->wrapPdfText($pdf, $this->pdfText((string) $value), $widths[$index] - 8);
                $maxLines = max($maxLines, count($wrappedCells[$index]));
            }
            $rowHeight = max(10, $maxLines * 5.2 + 4);
            if ($pdf->GetY() + $rowHeight > 276) {
                $pdf->AddPage();
                $drawHeader();
            }

            $left = 18;
            $top = $pdf->GetY();
            $pdf->SetDrawColor(218, 225, 220);
            $pdf->SetFillColor(...($rowIndex % 2 === 0 ? [247, 249, 247] : [255, 255, 255]));
            $x = $left;
            foreach ($row as $index => $value) {
                $pdf->Rect($x, $top, $widths[$index], $rowHeight, 'DF');
                $pdf->SetFont('Arial', '', 9);
                $pdf->SetTextColor(42, 48, 44);
                foreach ($wrappedCells[$index] as $lineNumber => $wrappedLine) {
                    $pdf->SetXY($x + 3, $top + 2 + ($lineNumber * 5.2));
                    $pdf->Cell($widths[$index] - 8, 5.2, $wrappedLine, 0, 0, $alignments[$index] ?? 'L');
                }
                $x += $widths[$index];
            }
            $pdf->SetY($top + $rowHeight);
        }
    }

    private function renderPdfTotal(Fpdi $pdf, string $label, string $value, float $labelWidth, float $valueWidth): void
    {
        if ($pdf->GetY() + 10 > 276) {
            $pdf->AddPage();
        }
        $pdf->SetFillColor(232, 246, 238);
        $pdf->SetDrawColor(180, 216, 194);
        $pdf->SetTextColor(24, 65, 43);
        $pdf->SetFont('Arial', 'B', 9);
        $left = 18;
        $top = $pdf->GetY();
        $pdf->Rect($left, $top, $labelWidth, 9, 'DF');
        $pdf->Rect($left + $labelWidth, $top, $valueWidth, 9, 'DF');
        $pdf->SetXY($left + 3, $top + 2);
        $pdf->Cell($labelWidth - 8, 5, $this->pdfText($label), 0, 0, 'L');
        $pdf->SetXY($left + $labelWidth + 3, $top + 2);
        $pdf->Cell($valueWidth - 8, 5, $this->pdfText($value), 0, 0, 'R');
        $pdf->SetY($top + 9);
    }

    private function wrapPdfText(Fpdi $pdf, string $text, float $maxWidth): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            if ($pdf->GetStringWidth($word) > $maxWidth) {
                if ($line !== '') {
                    $lines[] = $line;
                    $line = '';
                }

                $segments = [];
                $segment = '';
                foreach (str_split($word) as $character) {
                    if ($segment !== '' && $pdf->GetStringWidth($segment.$character) > $maxWidth) {
                        $segments[] = $segment;
                        $segment = $character;
                    } else {
                        $segment .= $character;
                    }
                }
                if ($segment !== '') {
                    $segments[] = $segment;
                }

                foreach ($segments as $segmentIndex => $segment) {
                    if ($segmentIndex < count($segments) - 1) {
                        $lines[] = $segment;
                    } else {
                        $line = $segment;
                    }
                }
                continue;
            }

            $candidate = $line === '' ? $word : $line.' '.$word;
            if ($line !== '' && $pdf->GetStringWidth($candidate) > $maxWidth) {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines ?: [''];
    }

    private function pdfText(string $text): string
    {
        $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        return $converted === false ? '' : $converted;
    }
}
