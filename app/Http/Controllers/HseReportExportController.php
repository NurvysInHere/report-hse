<?php

namespace App\Http\Controllers;

use App\Models\HseReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use App\Support\ExportSignature;

class HseReportExportController extends Controller
{
    public function export(Request $request)
    {
        $fileName = 'Laporan_HSE_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new HseReportExport($request),
            $fileName
        );
    }
}

class HseReportExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithColumnWidths
{
    protected Request $request;

    protected bool $hasData = false;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /*
    |--------------------------------------------------------------------------
    | Query Berdasarkan Semua Filter Riwayat
    |--------------------------------------------------------------------------
    */

    private function buildQuery()
    {
        $query = HseReport::query()->with('user');

        if ($this->request->filled('year')) {
            $year = filter_var(
                $this->request->input('year'),
                FILTER_VALIDATE_INT
            );

            if ($year !== false && $year >= 2000 && $year <= 2100) {
                $query->whereYear('activity_date', $year);
            }
        }

        if ($this->request->filled('location_type')) {
            $query->where(
                'location_type',
                $this->request->input('location_type')
            );
        }

        // Filter Area
        if ($this->request->filled('area')) {
            $query->whereRaw(
                'TRIM(area) = ?',
                [trim($this->request->input('area'))]
            );
        }

        // Filter Branch
        if ($this->request->filled('branch')) {
            $query->whereRaw(
                'TRIM(branch) = ?',
                [trim($this->request->input('branch'))]
            );
        }

        // Filter Jenis Kegiatan
        if ($this->request->filled('activity_type')) {
            $query->where(
                'activity_type',
                $this->request->input('activity_type')
            );
        }

        // Filter Bulan
        if ($this->request->filled('month')) {
            $month = filter_var(
                $this->request->input('month'),
                FILTER_VALIDATE_INT
            );

            if ($month !== false && $month >= 1 && $month <= 12) {
                $query->whereMonth('activity_date', $month);
            }
        }

        // Filter Tanggal Mulai
        if ($this->request->filled('start_date')) {
            $query->whereDate(
                'activity_date',
                '>=',
                $this->request->input('start_date')
            );
        }

        // Filter Tanggal Selesai
        if ($this->request->filled('end_date')) {
            $query->whereDate(
                'activity_date',
                '<=',
                $this->request->input('end_date')
            );
        }

        return $query
            ->orderBy('activity_date')
            ->orderBy('id');
    }

   
    public function collection(): Collection
    {
        $reports = $this->buildQuery()->get();

        if ($reports->isEmpty()) {
            $this->hasData = false;

            return collect([
                [
                    '',
                    'Belum Ada Data Laporan',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                ],
            ]);
        }

        $this->hasData = true;

        return $reports->values()->map(function ($report, $index) {
            $activityName = trim((string) $report->activity_name);
            $insight = trim((string) $report->insight);

            if ($insight === '') {
                $insight = $this->makeSummary($activityName);
            }

            return [
                $index + 1,
                $report->activity_type,
                $report->sub_activity_type,
                $activityName,
                $report->activity_date
                    ? Carbon::parse($report->activity_date)->format('d F Y')
                    : '',
                $report->bod_1,
                $report->area,
                $report->branch,
                $report->evidence_file,
                $insight,
            ];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Judul Kolom
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        return [
            'No',
            'Tipe Kegiatan',
            'Sub Kegiatan',
            'Nama Kegiatan',
            'Tanggal',
            'Regional',
            'Area',
            'Wilayah',
            'Evidence',
            'Insight',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Rangkuman Kegiatan
    |--------------------------------------------------------------------------
    */

    private function makeSummary(string $text): string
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

    /*
    |--------------------------------------------------------------------------
    | Lebar Kolom
    |--------------------------------------------------------------------------
    */

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 34,
            'C' => 22,
            'D' => 60,
            'E' => 22,
            'F' => 24,
            'G' => 18,
            'H' => 20,
            'I' => 45,
            'J' => 40,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Format Tampilan Excel
    |--------------------------------------------------------------------------
    */

    public function styles(Worksheet $sheet): ?array
    {
        // Format Header
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D12427'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        $lastRow = $sheet->getHighestRow();

        // Jika tidak ada laporan
        if (!$this->hasData) {
            $sheet->mergeCells('B2:J2');

            $sheet->getStyle('A2:J2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'A81A1D'],
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);

            $sheet->getRowDimension(2)->setRowHeight(30);
        } else {
            // Format Isi Tabel
            $sheet->getStyle("A2:J{$lastRow}")->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);

            // Nomor rata tengah
            $sheet->getStyle("A2:A{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Tanggal rata tengah
            $sheet->getStyle("E2:E{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Format Evidence
            $sheet->getStyle("I2:I{$lastRow}")
                ->getFont()
                ->getColor()
                ->setRGB('0563C1');

            $sheet->getStyle("I2:I{$lastRow}")
                ->getFont()
                ->setUnderline(true);

            for ($row = 2; $row <= $lastRow; $row++) {
                $sheet->getRowDimension($row)->setRowHeight(-1);
            }
        }

        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:J' . max(1, $lastRow));

        $this->addSignatureBlock($sheet, $lastRow);

        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | Blok Validasi (Identitas & Tanda Tangan) - Pojok Kanan Bawah
    |--------------------------------------------------------------------------
    */

    private function addSignatureBlock(Worksheet $sheet, int $lastRow): void
    {
        $count = $this->hasData ? max(0, $lastRow - 1) : 0;
        $sig = ExportSignature::make(Auth::user(), $count);

        $row = $lastRow + 2;
        $first = $row;

        $lines = [
            [$sig['exported_at'], false, 18],
            [$sig['title'], false, 18],
            ['', false, 62], // ruang tanda tangan
            [$sig['name'], true, 20],
            ['Kode Dokumen: ' . $sig['code'], false, 16],
        ];

        foreach ($lines as [$text, $bold, $height]) {
            $sheet->setCellValue("J{$row}", $text);
            $sheet->getRowDimension($row)->setRowHeight($height);
            $sheet->getStyle("J{$row}")->applyFromArray([
                'font' => ['bold' => $bold, 'size' => 10],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => false,
                ],
            ]);
            $row++;
        }

        // Garis tanda tangan di atas nama
        $nameRow = $first + 3;
        $sheet->getStyle("J{$nameRow}")->applyFromArray([
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);

        $codeRow = $first + 4;
        $sheet->getStyle("J{$codeRow}")->getFont()
            ->setSize(8)->getColor()->setRGB('64748B');
    }
}