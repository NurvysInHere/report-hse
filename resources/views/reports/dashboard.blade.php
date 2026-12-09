@extends('layouts.app')

@section('title', 'Dashboard HSE')

@section('content')
<style>
    .dashboard-section {
        margin-bottom: 20px;
    }

    .dashboard-heading {
        margin-bottom: 18px;
    }

    .dashboard-heading h1 {
        margin: 0 0 8px;
        color: #172554;
    }

    .dashboard-heading p {
        margin: 0;
        color: #64748b;
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .dashboard-filter-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .dashboard-filter-grid label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
    }

    .dashboard-filter-grid select {
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #d5d9e5;
        border-radius: 9px;
        background: #fff;
    }

    .dashboard-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
    }

    .dashboard-actions button {
        border: 0;
        cursor: pointer;
    }

    .dashboard-card-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
        min-width: 0;
    }

    .stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .stat-value {
        color: #172554;
        font-size: 28px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .stat-note {
        color: #64748b;
        font-size: 12px;
        margin-top: 7px;
    }

    .dashboard-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        vertical-align: middle;
        font-size: 13px;
    }

    .dashboard-table th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
    }

    .progress-track {
        height: 9px;
        width: 100%;
        min-width: 90px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #D12427;
        border-radius: 20px;
    }

    .dashboard-chart {
        position: relative;
        height: 330px;
        width: 100%;
    }

    .dashboard-subtitle {
        margin: 0 0 16px;
        color: #172554;
        font-size: 18px;
    }

    .dashboard-filter-inline {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: end;
        margin-bottom: 18px;
    }

    .dashboard-filter-inline label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-filter-inline select {
        min-width: 190px;
        min-height: 40px;
        padding: 8px 10px;
        border: 1px solid #d5d9e5;
        border-radius: 8px;
        background: #fff;
    }

    .dashboard-empty {
        padding: 18px;
        text-align: center;
        color: #64748b;
    }

    @media (max-width: 900px) {
        .dashboard-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-filter-grid,
        .dashboard-card-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-actions {
            justify-content: stretch;
        }

        .dashboard-actions > * {
            flex: 1;
        }

        .dashboard-card {
            padding: 16px;
        }
    }
</style>

<style>
.dashboard-heading{padding:28px 30px;background:linear-gradient(115deg,#fff 0%,#FDF3F3 100%);border-left:4px solid #D12427;border-radius:16px}
.dashboard-heading h1{font-size:28px;letter-spacing:-.04em}
.dashboard-card,.stat-card{box-shadow:0 10px 28px rgba(27,45,67,.045);border:1px solid #e6ecef}
.dashboard-card{padding:25px}
.stat-card{position:relative;overflow:hidden;padding:22px}
.stat-card:after{content:"";position:absolute;right:-24px;top:-28px;width:90px;height:90px;border-radius:50%;background:#eaf5f3}
.stat-label{position:relative;z-index:1;color:#718092;font-weight:600}
.stat-value{position:relative;z-index:1;font-size:31px;letter-spacing:-.04em}
.stat-note{position:relative;z-index:1}
.dashboard-subtitle{font-weight:800;letter-spacing:-.02em}
.dashboard-filter-grid select,.dashboard-filter-inline select{min-height:44px;padding:10px 13px;background:#fbfcfd}
.dashboard-actions .btn,.dashboard-actions button{border-radius:10px}
.dashboard-table{border-collapse:separate;border-spacing:0}
.dashboard-table th{background:#f3f7f8;color:#536477;font-size:11px;text-transform:uppercase;letter-spacing:.05em}
.dashboard-table td,.dashboard-table th{padding:14px 13px}
.dashboard-chart{border-radius:12px}
@media(max-width:600px){.dashboard-heading{padding:20px}.dashboard-card{padding:17px}}
</style>


<div class="dashboard-section dashboard-heading">
    <h1>Dashboard HSE</h1>
    <p>Ringkasan laporan kegiatan dan pencapaian target HSE.</p>
</div>

{{-- FILTER TARGET DAN RINGKASAN --}}
<section class="dashboard-section dashboard-card">
    <h2 class="dashboard-subtitle">Filter Dashboard</h2>

    <form method="GET" action="{{ route('reports.dashboard') }}">
        <div class="dashboard-filter-grid">
            <div>
                <label for="branch">Branch</label>
                <select name="branch" id="branch">
                    @foreach ($branchNames as $branch)
                        <option
                            value="{{ $branch }}"
                            @selected($selectedBranch === $branch)
                        >
                            {{ $branch }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="quarter">Quarter</label>
                <select name="quarter" id="quarter">
                    @foreach (['Q1', 'Q2', 'Q3', 'Q4'] as $quarter)
                        <option
                            value="{{ $quarter }}"
                            @selected($selectedQuarter === $quarter)
                        >
                            {{ $quarter }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="dashboard-actions">
            <button type="submit" class="btn">
                Terapkan Filter
            </button>
        </div>
    </form>
</section>

{{-- KARTU RINGKASAN --}}
<section class="dashboard-section">
    <div class="dashboard-card-grid">
        <div class="stat-card">
            <div class="stat-label">Total Laporan Quarter</div>
            <div class="stat-value">
                {{ number_format($monthlyReports) }}
            </div>
            <div class="stat-note">
                {{ $selectedBranch === 'all' ? 'Semua Branch' : $selectedBranch }} · {{ $selectedQuarter }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Target Laporan Quarter</div>
            <div class="stat-value">
                {{ number_format($monthlyTarget) }}
            </div>
            <div class="stat-note">
                {{ $summaryBranchCount }} Branch × 50 laporan × {{ $quarterMonthCount }} bulan
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Sisa Target Quarter</div>
            <div class="stat-value">
                {{ number_format($remainingTarget) }}
            </div>
            <div class="stat-note">
                Laporan yang masih dibutuhkan
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pencapaian Target Quarter</div>
            <div class="stat-value">
                {{ number_format($achievement, 1) }}%
            </div>
            <div class="stat-note">
                Persentase pencapaian Branch terpilih
            </div>
        </div>
    </div>
</section>

{{-- PENCAPAIAN TARGET PER BRANCH --}}
<section class="dashboard-section dashboard-card">
    <h2 class="dashboard-subtitle">Pencapaian Target per Branch</h2>

    <div class="dashboard-table-wrap">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Total Laporan</th>
                    <th>Target Quarter</th>
                    <th>Sisa Target</th>
                    <th>Pencapaian</th>
                    <th>Progress</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($branchProgress as $item)
                    <tr>
                        <td>{{ $item['branch'] }}</td>
                        <td>{{ number_format($item['total']) }}</td>
                        <td>{{ number_format($item['target']) }}</td>
                        <td>{{ number_format($item['remaining']) }}</td>
                        <td>{{ number_format($item['achievement'], 1) }}%</td>
                        <td>
                            <div class="progress-track">
                                <div
                                    class="progress-fill"
                                    style="width: {{ min(100, max(0, $item['achievement'])) }}%;"
                                ></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="dashboard-empty">
                            Belum ada Branch yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="dashboard-section dashboard-card">
    <h2 class="dashboard-subtitle">Riwayat Target per Branch</h2>

    <div class="dashboard-table-wrap">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Branch</th>
                    <th>Total Laporan</th>
                    <th>Target Bulanan</th>
                    <th>Sisa Target</th>
                    <th>Pencapaian</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($monthlyHistory as $month)
                    @forelse ($month['branches'] as $item)
                        <tr>
                            <td>{{ $month['month'] }}</td>
                            <td>{{ $item['branch'] }}</td>
                            <td>{{ number_format($item['total']) }}</td>
                            <td>{{ number_format($item['target']) }}</td>
                            <td>{{ number_format($item['remaining']) }}</td>
                            <td>{{ number_format($item['achievement'], 1) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td>{{ $month['month'] }}</td>
                            <td colspan="5" class="dashboard-empty">
                                Tidak ada data Branch.
                            </td>
                        </tr>
                    @endforelse
                @empty
                    <tr>
                        <td colspan="6" class="dashboard-empty">
                            Belum ada riwayat target.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- GRAFIK TOTAL LAPORAN PER QUARTER --}}
<section class="dashboard-section dashboard-card">
    <h2 class="dashboard-subtitle">Total Laporan per Quarter</h2>
    <p style="margin:0 0 16px;color:#7A828C;">
        Jumlah seluruh laporan pada Q1–Q4 untuk setiap tahun yang tersedia di data.
    </p>

    <div class="dashboard-chart">
        <canvas id="quarterlyChart"></canvas>
    </div>

    <div class="dashboard-table-wrap" style="margin-top:18px;overflow-x:auto;">
        <table class="dashboard-table" style="min-width:420px;">
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th>Q1</th>
                    <th>Q2</th>
                    <th>Q3</th>
                    <th>Q4</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quarterlyData as $yr => $perQuarter)
                    <tr>
                        <td><strong>{{ $yr }}</strong></td>
                        @foreach ($perQuarter as $total)
                            <td>{{ number_format($total, 0, ',', '.') }}</td>
                        @endforeach
                        <td><strong>{{ number_format(array_sum($perQuarter), 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- GRAFIK AKTIVITAS HARIAN --}}
<section class="dashboard-section dashboard-card">
    <h2 class="dashboard-subtitle">Grafik Aktivitas Laporan Harian</h2>

    <form method="GET" action="{{ route('reports.dashboard') }}"
          class="dashboard-filter-inline">

        <input type="hidden" name="branch" value="{{ $selectedBranch }}">
        <input type="hidden" name="quarter" value="{{ $selectedQuarter }}">

        <div>
            <label for="daily_branch">Filter Branch Grafik</label>
            <select name="daily_branch" id="daily_branch">
                <option value="all" @selected($selectedDailyBranch === 'all')>Semua Branch</option>
                @foreach ($branchNames as $branch)
                    <option
                        value="{{ $branch }}"
                        @selected($selectedDailyBranch === $branch)
                    >
                        {{ $branch }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">
            Terapkan
        </button>
    </form>

    <div class="dashboard-chart">
        <canvas id="dailyActivityChart"></canvas>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('dailyActivityChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = @json($dailyLabels);
    const values = @json($dailyData);

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Jumlah Laporan',
                data: values,
                backgroundColor: '#D12427',
                borderRadius: 5,
                maxBarThickness: 28
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                }
            },

            plugins: {
                legend: {
                    display: true
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.parsed.y + ' laporan';
                        }
                    }
                }
            }
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const quarterCanvas = document.getElementById('quarterlyChart');

    if (!quarterCanvas || typeof Chart === 'undefined') {
        return;
    }

    const quarterlyData = @json($quarterlyData);
    const palette = ['#D12427', '#676463', '#F08C8E', '#A81A1D', '#A9A6A4', '#6E0F12'];

    const datasets = Object.keys(quarterlyData).map(function (year, index) {
        return {
            label: 'Tahun ' + year,
            data: quarterlyData[year],
            backgroundColor: palette[index % palette.length],
            borderRadius: 5,
            maxBarThickness: 42
        };
    });

    new Chart(quarterCanvas, {
        type: 'bar',
        data: {
            labels: ['Q1 (Jan–Mar)', 'Q2 (Apr–Jun)', 'Q3 (Jul–Sep)', 'Q4 (Okt–Des)'],
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            },
            plugins: {
                legend: { display: true },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' laporan';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection