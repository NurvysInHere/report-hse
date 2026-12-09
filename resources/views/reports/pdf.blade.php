<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian Kegiatan HSE</title>

    <style>
        @page {
            margin: 20px 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #1e293b;
        }

        h1 {
            text-align: center;
            font-size: 16px;
            margin: 0 0 6px;
            color: #D12427;
        }

        .subtitle {
            text-align: center;
            font-size: 9px;
            margin-bottom: 15px;
            color: #64748b;
        }

        .info {
            margin-bottom: 12px;
            font-size: 8px;
            line-height: 1.7;
        }

        .filter-info {
            margin-bottom: 12px;
            padding: 7px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #D12427;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
        }

        th, td {
            border: 1px solid #000000;
            padding: 5px 4px;
            vertical-align: top;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
        }

        td {
            line-height: 1.4;
        }

        .center {
            text-align: center;
        }

        .evidence {
            color: #0563C1;
        }

        .empty-data {
            text-align: center;
            font-weight: bold;
            padding: 15px;
            color: #64748b;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 7px;
            color: #64748b;
        }


        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; border-bottom: 2px solid #D12427; }
        .header-table td { border: 0; padding: 0 0 6px; vertical-align: middle; }
        .header-logo img { height: 34px; }
        .header-title h1 { text-align: right; margin: 0; }
        .header-title .subtitle { text-align: right; margin: 2px 0 0; }

        .sign-wrap { margin-top: 22px; page-break-inside: avoid; }
        .sign-table { width: 100%; border-collapse: collapse; }
        .sign-table td { border: 0; padding: 0; }
        .sign-box { width: 100%; text-align: center; font-size: 8px; line-height: 1.5; }
        .sign-space { height: 55px; }
        .sign-name { font-weight: bold; border-top: 1px solid #000; padding-top: 3px; }
        .sign-code { margin-top: 6px; font-size: 6.5px; color: #64748b; }
        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td class="header-logo" style="width: 35%;">
                @if (!empty($logoData))
                    <img src="{{ $logoData }}" alt="Telkom Akses">
                @endif
            </td>
            <td class="header-title">
                <h1>REPORT HARIAN KEGIATAN HSE</h1>
                <div class="subtitle">
                    Rekapitulasi Laporan Kegiatan Health, Safety, and Environment
                </div>
            </td>
        </tr>
    </table>

    <div class="info">
        <strong>Tanggal Export:</strong>
        {{ $exportDate->format('d/m/Y H:i') }}

        <br>

        <strong>Jumlah Laporan:</strong>
        {{ $reports->count() }} laporan
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 10%;">Tipe Kegiatan</th>
                <th style="width: 9%;">Sub Kegiatan</th>
                <th style="width: 19%;">Nama Kegiatan</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 12%;">Regional</th>
                <th style="width: 9%;">Area</th>
                <th style="width: 9%;">Wilayah</th>
                <th style="width: 9%;">Evidence</th>
                <th style="width: 11%;">Insight</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($reports as $index => $report)

                @php
                    $activityName = trim((string) $report->activity_name);
                    $insight = trim((string) $report->insight);

                    if ($insight === '') {
                        $insight = \App\Http\Controllers\HseReportPdfExportController::makeSummary(
                            $activityName
                        );
                    }

                    $evidenceName = $report->evidence_file
                        ? basename($report->evidence_file)
                        : '-';
                @endphp

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $report->activity_type ?? '-' }}
                    </td>

                    <td>
                        {{ $report->sub_activity_type ?? '-' }}
                    </td>

                    <td>
                        {{ $activityName !== '' ? $activityName : '-' }}
                    </td>

                    <td class="center">
                        {{ $report->activity_date
                            ? \Carbon\Carbon::parse($report->activity_date)->format('d F Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $report->bod_1 ?? '-' }}
                    </td>

                    <td>
                        {{ $report->area ?? '-' }}
                    </td>

                    <td>
                        {{ $report->branch ?? '-' }}
                    </td>

                    <td class="evidence">
                        {{ $evidenceName }}
                    </td>

                    <td>
                        {{ $insight !== '' ? $insight : '-' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10" class="empty-data">
                        Belum Ada Data Laporan
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

    <div class="sign-wrap">
        <table class="sign-table">
            <tr>
                <td style="width: 78%;"></td>
                <td style="width: 22%;">
                    <div class="sign-box">
                        <div>{{ $signature['exported_at'] }}</div>
                        <div>{{ $signature['title'] }}</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $signature['name'] }}</div>
                        <div class="sign-code">Kode Dokumen: {{ $signature['code'] }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Laporan HSE.
    </div>

</body>
</html>