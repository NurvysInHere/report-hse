<?php

namespace App\Http\Controllers;

use App\Models\HseReport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Support\ExportSignature;
use Illuminate\Support\Facades\Auth;

class HseReportPdfExportController extends Controller
{
    public function export(Request $request)
    {
        $query = HseReport::query();

        if ($request->filled('year')) {
            $year = filter_var(
                $request->input('year'),
                FILTER_VALIDATE_INT
            );

            if ($year !== false && $year >= 2000 && $year <= 2100) {
                $query->whereYear('activity_date', $year);
            }
        }

        if ($request->filled('location_type')) {
            $query->where(
                'location_type',
                $request->input('location_type')
            );
        }

        if ($request->filled('area')) {
            $query->whereRaw(
                'TRIM(area) = ?',
                [trim($request->input('area'))]
            );
        }
    
        /*
        |--------------------------------------------------------------------------
        | Filter Branch
        |--------------------------------------------------------------------------
        */

        if ($request->filled('branch')) {
            $query->whereRaw(
                'TRIM(branch) = ?',
                [trim($request->input('branch'))]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Jenis Kegiatan
        |--------------------------------------------------------------------------
        */

        if ($request->filled('activity_type')) {
            $query->where(
                'activity_type',
                $request->input('activity_type')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Bulan
        |--------------------------------------------------------------------------
        */

        if ($request->filled('month')) {
            $month = filter_var(
                $request->input('month'),
                FILTER_VALIDATE_INT
            );

            if ($month !== false && $month >= 1 && $month <= 12) {
                $query->whereMonth('activity_date', $month);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Tanggal Mulai
        |--------------------------------------------------------------------------
        */

        if ($request->filled('start_date')) {
            $query->whereDate(
                'activity_date',
                '>=',
                $request->input('start_date')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Tanggal Selesai
        |--------------------------------------------------------------------------
        */

        if ($request->filled('end_date')) {
            $query->whereDate(
                'activity_date',
                '<=',
                $request->input('end_date')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil Data Laporan
        |--------------------------------------------------------------------------
        */

        $reports = $query
            ->orderBy('activity_date')
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Kirim Data ke PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView('reports.pdf', [
            'reports' => $reports,

            'filters' => $request->only([
                'year',
                'location_type',
                'area',
                'branch',
                'activity_type',
                'month',
                'start_date',
                'end_date',
            ]),

            'exportDate' => now(),

            'signature' => ExportSignature::make(
                Auth::user(),
                $reports->count()
            ),

            'logoData' => self::logoDataUri(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan_HSE_' . now()->format('Ymd_His') . '.pdf'
        );
    }

    /**
     * Logo sebagai data URI agar selalu tampil di DomPDF
     * tanpa bergantung pada pengaturan akses file/remote.
     */
    private static function logoDataUri(): ?string
    {
        $path = public_path('images/logo-telkom-akses.png');

        if (!is_file($path)) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode(file_get_contents($path));
    }

    /**
     * Membuat rangkuman otomatis jika Insight kosong.
     */
    public static function makeSummary(string $text): string
    {
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = trim($text);

        if ($text === '') {
            return '-';
        }

        $sentences = preg_split(
            '/(?<=[.!?])\s+/u',
            $text,
            2
        );

        $summary = trim($sentences[0] ?? $text);

        if (mb_strlen($summary) > 250) {
            $summary = mb_substr($summary, 0, 247) . '...';
        }

        return $summary;
    }
}
