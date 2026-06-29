<?php

namespace App\Services;

use App\Models\RtProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class ResidentDataReportService
{
    public function __construct(
        private readonly ResidentDataIndexService $residentDataIndex,
    ) {}

    public function downloadPdf(
        RtProfile $rt,
        string $filter,
        string $kategori,
        string $search,
        string $issuedBy = 'rt',
    ): Response {
        $households = $this->residentDataIndex
            ->buildHouseholdQuery($rt, $filter, $kategori, $search)
            ->get()
            ->filter(fn ($household) => $household->residents->isNotEmpty())
            ->values();

        $kategoriLabel = collect(ResidentDataIndexService::KATEGORI_OPTIONS)
            ->firstWhere('value', $kategori)['label'] ?? ucfirst($kategori);

        $filterLabels = [
            'aktif' => 'Aktif',
            'arsip' => 'Arsip',
            'semua' => 'Semua status',
        ];

        $generatedAt = now('Asia/Jayapura');

        $pdf = Pdf::loadView('rt.resident-data.report-pdf', [
            'rt' => $rt,
            'households' => $households,
            'filter' => $filter,
            'filterLabel' => $filterLabels[$filter] ?? ucfirst($filter),
            'kategori' => $kategori,
            'kategoriLabel' => $kategoriLabel,
            'search' => $search,
            'totalHouseholds' => $households->count(),
            'totalResidents' => $households->sum(fn ($household) => $household->residents->count()),
            'generatedAt' => $generatedAt,
            'issuedBy' => $issuedBy,
            'kelurahanName' => config('kelurahan.nama'),
        ])->setPaper('a4', 'landscape');

        $prefix = $issuedBy === 'kelurahan' ? 'laporan-kelurahan-data-warga' : 'laporan-rt-data-warga';

        return $pdf->download($prefix.'-'.now('Asia/Jayapura')->format('Ymd-His').'.pdf');
    }
}
