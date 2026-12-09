@extends('layouts.app')
@section('title', 'Riwayat Laporan HSE')
@section('content')
<style>
    .history-heading {
        margin-bottom: 20px;
    }

    .history-heading h1 {
        margin: 0 0 10px;
        color: #172554;
    }

    .history-heading p {
        margin: 0;
        color: #64748b;
    }

    .history-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .history-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
    }

    .history-filter-grid label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .history-filter-grid select {
        width: 100%;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid #d5d9e5;
        border-radius: 9px;
        background: #fff;
    }

    .history-filter-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
    }

    .history-filter-actions .right-actions {
        display: flex;
        gap: 10px;
    }

    .history-title-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .history-title-row h2 {
        margin: 0 0 7px;
        color: #172554;
    }

    .history-count {
        color: #64748b;
        font-size: 13px;
    }

    .history-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .history-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: collapse;
    }

    .history-table th,
    .history-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        vertical-align: top;
        font-size: 13px;
    }

    .history-table th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        white-space: nowrap;
    }

    .history-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .history-number,
    .history-date {
        text-align: center !important;
        white-space: nowrap;
    }

    .history-activity {
        min-width: 160px;
    }

    .history-name {
        min-width: 250px;
        max-width: 330px;
    }

    .history-area {
        min-width: 130px;
    }

    .history-insight {
        min-width: 250px;
        max-width: 350px;
    }

    .history-text {
        white-space: normal;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .history-evidence {
        min-width: 100px;
        white-space: nowrap;
    }

    .history-actions {
        min-width: 150px;
    }

    .history-action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .history-action-buttons form {
        margin: 0;
    }

    .history-action-buttons .btn {
        padding: 7px 11px;
        font-size: 12px;
    }

    .history-empty {
        text-align: center !important;
        padding: 35px !important;
        color: #64748b;
    }

    .history-pagination {
        margin-top: 20px;
    }

    .history-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 9px;
        background: #dcfce7;
        color: #166534;
    }

    @media (max-width: 750px) {
        .history-filter-grid {
            grid-template-columns: 1fr;
        }

        .history-filter-actions,
        .history-title-row {
            align-items: stretch;
            flex-direction: column;
        }

        .history-filter-actions .right-actions {
            width: 100%;
        }

        .history-filter-actions .right-actions > *,
        .history-filter-actions > * {
            flex: 1;
        }

        .history-card {
            padding: 17px;
        }
    }
</style>

<style>
.history-heading{padding:27px 29px;background:linear-gradient(115deg,#fff 0%,#FDF3F3 100%);border-left:4px solid #D12427}
.history-heading h1{font-size:27px;letter-spacing:-.04em}
.history-card{padding:24px;border:1px solid #e6ecef;box-shadow:0 10px 28px rgba(27,45,67,.045)}
.history-filter-grid{gap:16px}
.history-filter-grid label{font-size:12px;color:#536477}
.history-filter-grid select{min-height:44px;padding:10px 12px;background:#fbfcfd}
.history-filter-actions{margin-top:20px}
.history-filter-actions .btn{border-radius:10px}
.history-title-row{align-items:flex-start}
.history-title-row h2{font-weight:800;letter-spacing:-.025em}
.history-table-wrap{border-color:#e5ebef;border-radius:13px}
.history-table{border-collapse:separate;border-spacing:0}
.history-table th{background:#f2f7f7;color:#536477;text-transform:uppercase;font-size:10px;letter-spacing:.055em;padding:14px 12px}
.history-table td{padding:14px 12px;color:#465365;line-height:1.65}
.history-table tbody tr:nth-child(even){background:#fbfcfc}
.history-table tbody tr:hover{background:#f1f8f7}
.history-text{line-height:1.7}
.history-action-buttons .btn{border-radius:8px}
.history-pagination {
    margin-top: 22px;
    padding-top: 15px;
    border-top: 1px solid #e5ebef;
    display: flex;
    justify-content: center;
    overflow-x: auto;
}

.history-pagination nav {
    display: flex;
    justify-content: center;
}

.history-pagination svg {
    width: 18px;
    height: 18px;
}
@media(max-width:750px){.history-card{padding:16px}.history-heading{padding:20px}}
</style>

<section class="history-card history-heading">
    <h1>Riwayat Laporan HSE</h1>
    <p>Kelola dan temukan laporan kegiatan yang telah dikirim.</p>
</section>

<section class="history-card">
    <h2 style="margin-top:0; margin-bottom:20px;">
        Filter Pencarian
    </h2>

    <form method="GET" action="{{ route('reports.history') }}">
        <div class="history-filter-grid">

            <div>
                <label for="month">Bulan</label>

                @php
                    $monthNames = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ];
                @endphp

                <select name="month" id="month">
                    <option value="">Semua Bulan</option>

                    @foreach ($monthNames as $monthNumber => $monthName)
                        <option
                            value="{{ $monthNumber }}"
                            @selected((string) ($filters['month'] ?? '') === (string) $monthNumber)
                        >
                            {{ $monthName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="year">Tahun</label>
                <select name="year" id="year">
                    <option value="">Semua Tahun</option>
                    @foreach (($years ?? [now()->year, now()->year + 1]) as $year)
                        <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="area">Area</label>

                <select name="area" id="area">
                    <option value="">Semua Area</option>

                    @foreach ($areas as $area)
                        <option
                            value="{{ $area }}"
                            @selected(($filters['area'] ?? '') === $area)
                        >
                            {{ $area }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="branch">Branch</label>

                <select name="branch" id="branch">
                    <option value="">Semua Branch</option>

                    @foreach ($branches as $branch)
                        <option
                            value="{{ $branch }}"
                            @selected(($filters['branch'] ?? '') === $branch)
                        >
                            {{ $branch }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="history-filter-actions">
            <a
                href="{{ route('reports.history') }}"
                class="btn secondary"
            >
                Reset Filter
            </a>

            <div class="right-actions">
                <button type="submit" class="btn">
                    Cari Laporan
                </button>
            </div>
        </div>
    </form>
</section>

<section class="history-card">

    <div class="history-title-row">
        <div>
            <h2>Data Laporan HSE</h2>

            <div class="history-count">
                Menampilkan
                {{ $reports->firstItem() ?? 0 }}
                –
                {{ $reports->lastItem() ?? 0 }}
                dari
                {{ $reports->total() }}
                laporan
            </div>
        </div>

        <a
            href="{{ route('reports.export', request()->only([
                'month',
                'year',
                'area',
                'branch',
                'location_type',
                'activity_type',
                'start_date',
                'end_date',
            ])) }}"
            class="btn"
        >
            Export ke Excel
        </a>
        <a href="{{ route('reports.export.pdf', request()->query()) }}"
   class="btn btn-danger">
    Export PDF
</a>
    </div>

    @if (session('success'))
        <div class="history-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($reports->isEmpty())
        <div class="history-empty">
            <h3>Belum Ada Laporan</h3>

            <p>
                Tidak ditemukan laporan yang sesuai dengan filter pencarian.
            </p>

            <a href="{{ route('reports.create') }}" class="btn">
                Buat Laporan Baru
            </a>
        </div>
    @else

        <div class="history-table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th class="history-number">No.</th>
                        <th class="history-date">Tanggal</th>
                        <th class="history-activity">Tipe Kegiatan</th>
                        <th class="history-activity">Sub Kegiatan</th>
                        <th class="history-name">Nama Kegiatan</th>
                        <th class="history-area">Area</th>
                        <th class="history-area">BOD-1</th>
                        <th class="history-area">Branch</th>
                        <th class="history-evidence">Evidence</th>
                        <th class="history-insight">Insight</th>

                        @if (auth()->user()->role === 'staff_executive')
                            <th class="history-actions">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td class="history-number">
                                {{ $reports->firstItem() + $loop->index }}
                            </td>

                            <td class="history-date">
                                {{ \Carbon\Carbon::parse($report->activity_date)->format('d/m/Y') }}
                            </td>

                            <td>
                                <div class="history-text">
                                    {{ $report->activity_type ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="history-text">
                                    {{ $report->sub_activity_type ?: '-' }}
                                </div>
                            </td>

                            <td class="history-name">
                                <div class="history-text">
                                    {{ $report->activity_name ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="history-text">
                                    {{ $report->area ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="history-text">
                                    {{ $report->bod_1 ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="history-text">
                                    {{ $report->branch ?: '-' }}
                                </div>
                            </td>

                            <td class="history-evidence">
                                @if ($report->evidence_file)
                                    <a
                                        href="{{ route('reports.evidence', $report) }}"
                                        class="btn secondary"
                                    >
                                        Unduh
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="history-insight">
                                <div class="history-text">
                                    {{ $report->insight ?: '-' }}
                                </div>
                            </td>

                            @if (auth()->user()->role === 'staff_executive')
                                <td class="history-actions">
                                    <div class="history-action-buttons">

                                        <a
                                            href="{{ route('reports.edit', $report) }}"
                                            class="btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('reports.destroy', $report) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini?');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn secondary"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="history-pagination">
            {{ $reports->links() }}
        </div>

    @endif
</section>
@endsection