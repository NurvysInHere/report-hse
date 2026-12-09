<?php
namespace App\Http\Controllers;
use App\Models\HseReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HseReportController extends Controller
{
    private const LOCATIONS = [
        'Head Office',
        'Area',
        'GM',
        'PMO',
        'Branch',
    ];

    private const ACTIVITIES = [
        'P2K3',
        'Management Walkdown',
        'Inspeksi KBM',
        'Safety Patrol',
        'Program Kesehatan',
        'Campaign "Go Safety & Go Healthy"',
        'Social Health Contribution',
    ];

    private const AREAS = [
    'Sumatera',
    'Jabotabek Jabar',
    'Jawa Bali',
    'Pamasuka',
];

private const BOD_OPTIONS = [
    'PMO Area Sumatera',
    'PMO Area Jabotabek Jabar',
    'PMO Area Jawa Bali',
    'PMO Area Pamasuka',
    'Sumbagsel',
    'Sumbagteng',
    'Sumbagut',
    'Banten',
    'Eastern Jabotabek',
    'Jabar',
    'Jakarta',
    'Bali Nusra',
    'Jateng Diy',
    'Jatim',
    'Kalbagbar',
    'Kalbagtim',
    'Maluku Papua',
    'Sulbagsel',
];

private const BRANCHES = [
    'Bengkulu',
    'Jambi',
    'Lampung',
    'Palembang',
    'Pangkal Pinang',
    'Batam',
    'Bukittinggi',
    'Dumai',
    'Padang',
    'Pekanbaru',
    'Banda Aceh',
    'Binjai',
    'Medan',
    'Padang Sidempuan',
    'Pematang Siantar',
    'Rantau Prapat',
    'Serang',
    'Tangerang',
    'Bekasi',
    'Bogor',
    'Karawang',
    'Bandung',
    'Cirebon',
    'Soreang',
    'Tasikmalaya',
    'Northern Jakarta',
    'Southern Jakarta',
    'Denpasar',
    'Flores',
    'Kupang',
    'Mataram',
    'Magelang',
    'Pekalongan',
    'Purwokerto',
    'Semarang',
    'Surakarta',
    'Yogyakarta',
    'Jember',
    'Lamongan',
    'Madiun',
    'Malang',
    'Sidoarjo',
    'Surabaya',
    'Palangkaraya',
    'Pangkalanbun',
    'Pontianak',
    'Balikpapan',
    'Banjarmasin',
    'Samarinda',
    'Tarakan',
    'Ambon',
    'Jayapura',
    'Sorong',
    'Timika',
    'Bone',
    'Kendari',
    'Makassar',
];
    
    private const SUB_ACTIVITIES = [
        'P2K3' => [
            'Rapat P2K3',
            'Sosialisasi K3',
            'Evaluasi Program K3',
        ],
        'Management Walkdown' => [
            'Walkdown Pimpinan',
            'Tindak Lanjut Temuan',
        ],
        'Inspeksi KBM' => [
            'Inspeksi Kendaraan',
            'Pemeriksaan Pengemudi',
        ],
        'Safety Patrol' => [
            'Patroli Keselamatan',
            'Tindak Lanjut Temuan',
        ],
        'Program Kesehatan' => [
            'Pemeriksaan Kesehatan',
            'Edukasi Kesehatan',
        ],
        'Campaign "Go Safety & Go Healthy"' => [
            'Go Safety',
            'Go Healthy',
            'Sosialisasi Campaign',
        ],
        'Social Health Contribution' => [
            'Bakti Sosial Kesehatan',
            'Edukasi Masyarakat',
        ],
    ];


    private function isStaffExecutive(): bool
    {
        return Auth::check()
            && Auth::user()->role === 'staff_executive';
    }

    private function ensureStaffExecutive(): void
    {
        abort_unless(
            $this->isStaffExecutive(),
            403,
            'Anda tidak memiliki izin untuk melakukan tindakan ini.'
        );
    }

    private function getAreas()
{
    return collect(self::AREAS);
}


    private function getBranches()
{
    return collect(self::BRANCHES);
}


    private function getBodOptions()
{
    return collect(self::BOD_OPTIONS);
}

    /*
    |--------------------------------------------------------------------------
    | Halaman Buat Laporan
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('reports.create', [
            'locations' => self::LOCATIONS,
            'activities' => self::ACTIVITIES,
            'subActivities' => self::SUB_ACTIVITIES,
            'areas' => $this->getAreas(),
            'bodOptions' => $this->getBodOptions(),
            'branches' => $this->getBranches(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Laporan
    |--------------------------------------------------------------------------
    */

    private function reportRules(bool $requireEvidence = true): array
    {
        $rules = [
            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'location_type' => [
                'required',
                Rule::in(self::LOCATIONS),
            ],

            'activity_type' => [
                'required',
                Rule::in(self::ACTIVITIES),
            ],

            'sub_activity_type' => [
                'nullable',
                'string',
                'max:255',
            ],

            'activity_name' => [
                'required',
                'string',
                'max:10000',
            ],

            'activity_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'area' => [
    'nullable',
    Rule::in(self::AREAS),
],

'bod_1' => [
    'nullable',
    Rule::in(self::BOD_OPTIONS),
],

'branch' => [
    'nullable',
    Rule::in(self::BRANCHES),
],

            'insight' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ];

        $rules['evidence_file'] = $requireEvidence
            ? ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:1024']
            : ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:1024'];

        return $rules;
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Laporan Baru
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate($this->reportRules(true));

        if (
            !empty($validated['sub_activity_type'])
            && !in_array(
                $validated['sub_activity_type'],
                self::SUB_ACTIVITIES[$validated['activity_type']] ?? [],
                true
            )
        ) {
            return back()
                ->withErrors([
                    'sub_activity_type' => 'Sub kegiatan tidak sesuai dengan tipe kegiatan.',
                ])
                ->withInput();
        }

        $evidencePath = $request->file('evidence_file')
            ->store('hse-evidence', 'local');

        HseReport::create([
            'user_id' => Auth::id(),
            'email' => $validated['email'],
            'record_email' => Auth::user()->email ?? $validated['email'],
            'location_type' => $validated['location_type'],
            'activity_type' => $validated['activity_type'],
            'sub_activity_type' => $validated['sub_activity_type'] ?? null,
            'activity_name' => $validated['activity_name'],
            'activity_date' => $validated['activity_date'],
            'area' => $validated['area'] ?? null,
            'bod_1' => $validated['bod_1'] ?? null,
            'branch' => $validated['branch'] ?? null,
            'evidence_file' => $evidencePath,
            'insight' => $validated['insight'] ?? null,
        ]);

        return redirect()
            ->route('reports.history')
            ->with('success', 'Laporan HSE berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Laporan
    |--------------------------------------------------------------------------
    */

   
public function history(Request $request)
{
    // Staff dan Staff Executive dapat melihat seluruh laporan.
    $query = HseReport::query()->with('user');

    /*
    |--------------------------------------------------------------------------
    | Filter Tahun
    |--------------------------------------------------------------------------
    */

    if ($request->filled('year')) {
        $year = filter_var(
            $request->input('year'),
            FILTER_VALIDATE_INT
        );

        if ($year !== false && $year >= 2000 && $year <= 2100) {
            $query->whereYear('activity_date', $year);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Lokasi
    |--------------------------------------------------------------------------
    */

    if ($request->filled('location_type')) {
        $query->where(
            'location_type',
            $request->input('location_type')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Area
    |--------------------------------------------------------------------------
    */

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
    | Filter Rentang Tanggal
    |--------------------------------------------------------------------------
    */

    if ($request->filled('start_date')) {
        $query->whereDate(
            'activity_date',
            '>=',
            $request->input('start_date')
        );
    }

    if ($request->filled('end_date')) {
        $query->whereDate(
            'activity_date',
            '<=',
            $request->input('end_date')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Tampilkan Hasil
    |--------------------------------------------------------------------------
    */

    $reports = $query
        ->orderByDesc('activity_date')
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return view('reports.index', [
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

             'locations' => self::LOCATIONS,
             'activities' => self::ACTIVITIES,
             'areas' => $this->getAreas(),
             'branches' => $this->getBranches(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Form Edit Laporan
    |--------------------------------------------------------------------------
    */

    public function edit(HseReport $report)
    {
        $this->ensureStaffExecutive();

        return view('reports.edit', [
            'report' => $report,
            'locations' => self::LOCATIONS,
            'activities' => self::ACTIVITIES,
            'subActivities' => self::SUB_ACTIVITIES,
            'areas' => $this->getAreas(),
            'bodOptions' => $this->getBodOptions(),
            'branches' => $this->getBranches(),
        ]);
    }
        /*
    |--------------------------------------------------------------------------
    | Perbarui Laporan
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, HseReport $report)
    {
        $this->ensureStaffExecutive();

        $validated = $request->validate(
            $this->reportRules(false)
        );

        if (
            !empty($validated['sub_activity_type'])
            && !in_array(
                $validated['sub_activity_type'],
                self::SUB_ACTIVITIES[$validated['activity_type']] ?? [],
                true
            )
        ) {
            return back()
                ->withErrors([
                    'sub_activity_type' => 'Sub kegiatan tidak sesuai dengan tipe kegiatan.',
                ])
                ->withInput();
        }

        $data = [
            'email' => $validated['email'],
            'location_type' => $validated['location_type'],
            'activity_type' => $validated['activity_type'],
            'sub_activity_type' => $validated['sub_activity_type'] ?? null,
            'activity_name' => $validated['activity_name'],
            'activity_date' => $validated['activity_date'],
            'area' => $validated['area'] ?? null,
            'bod_1' => $validated['bod_1'] ?? null,
            'branch' => $validated['branch'] ?? null,
            'insight' => $validated['insight'] ?? null,
        ];

        if ($request->hasFile('evidence_file')) {
            $newPath = $request->file('evidence_file')
                ->store('hse-evidence', 'local');

            if (
                $report->evidence_file
                && Storage::disk('local')->exists($report->evidence_file)
            ) {
                Storage::disk('local')->delete($report->evidence_file);
            }

            $data['evidence_file'] = $newPath;
        }

        $report->update($data);

        return redirect()
            ->route('reports.history')
            ->with('success', 'Laporan HSE berhasil diperbarui.');
    }


    public function destroy(HseReport $report)
    {
        $this->ensureStaffExecutive();

        if (
            $report->evidence_file
            && Storage::disk('local')->exists($report->evidence_file)
        ) {
            Storage::disk('local')->delete($report->evidence_file);
        }

        $report->delete();

        return redirect()
            ->route('reports.history')
            ->with('success', 'Laporan HSE berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Unduh Bukti Kegiatan
    |--------------------------------------------------------------------------
    */

    public function evidence(HseReport $report)
    {
        abort_unless(
            $this->isStaffExecutive()
            || (int) $report->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki izin untuk mengakses bukti laporan ini.'
        );

        abort_unless(
            $report->evidence_file
            && Storage::disk('local')->exists($report->evidence_file),
            404,
            'File bukti kegiatan tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $report->evidence_file
        );
    }


    public function dashboard(Request $request)
    {
        $targetPerBranch = 50;
        $now = Carbon::now();
        $year = $now->year;
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $branchNames = $this->getBranches()->values();
        $defaultBranch = $branchNames->first();
        $selectedBranch = $request->query('branch', $defaultBranch);

        if (!$branchNames->contains($selectedBranch)) {
            $selectedBranch = $defaultBranch;
        }
        $quarterRanges = [
            'Q1' => [1, 3],
            'Q2' => [4, 6],
            'Q3' => [7, 9],
            'Q4' => [10, 12],
        ];

        $selectedQuarter = strtoupper(
            $request->query('quarter', 'Q1')
        );

        if (!array_key_exists($selectedQuarter, $quarterRanges)) {
            $selectedQuarter = 'Q1';
        }

        [$startMonth, $endMonth] = $quarterRanges[$selectedQuarter];

        $selectedMonths = range($startMonth, $endMonth);
        $quarterMonthCount = count($selectedMonths);

        /*
        |--------------------------------------------------------------------------
        | Filter Grafik Aktivitas Harian
        |--------------------------------------------------------------------------
        */

        $selectedDailyBranch = $request->query(
            'daily_branch',
            $selectedBranch
        );

        if (
            $selectedDailyBranch !== 'all'
            && !$branchNames->contains($selectedDailyBranch)
        ) {
            $selectedDailyBranch = $selectedBranch;
        }

        /*
        |--------------------------------------------------------------------------
        | Total Laporan per Branch pada Quarter Terpilih
        |--------------------------------------------------------------------------
        */

        $quarterBranchCounts = HseReport::query()
            ->selectRaw(
                'TRIM(branch) as branch_name, COUNT(*) as total'
            )
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', '>=', $startMonth)
            ->whereMonth('activity_date', '<=', $endMonth)
            ->whereNotNull('branch')
            ->whereRaw("TRIM(branch) != ''")
            ->groupByRaw('TRIM(branch)')
            ->get()
            ->keyBy('branch_name');

        /*
        |--------------------------------------------------------------------------
        | Pencapaian Target per Branch
        |--------------------------------------------------------------------------
        */

        $branchesForProgress = $selectedBranch === 'all'
            ? $branchNames
            : $branchNames->filter(function ($branch) use ($selectedBranch) {
                return $branch === $selectedBranch;
            })->values();

        $quarterTarget = $targetPerBranch * $quarterMonthCount;

        $branchProgress = $branchesForProgress
            ->map(function ($branch) use (
                $quarterBranchCounts,
                $quarterTarget
            ) {
                $total = (int) (
                    $quarterBranchCounts->get($branch)->total ?? 0
                );

                return [
                    'branch' => $branch,
                    'total' => $total,
                    'target' => $quarterTarget,
                    'remaining' => max(0, $quarterTarget - $total),
                    'achievement' => $quarterTarget > 0
                        ? round(($total / $quarterTarget) * 100, 1)
                        : 0,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Kartu Ringkasan
        |--------------------------------------------------------------------------
        */

        if ($selectedBranch === 'all') {
            // Ringkasan gabungan menghitung seluruh laporan dari semua Branch.
            $monthlyReports = (int) $quarterBranchCounts->sum('total');

            // Mengikuti kebutuhan target gabungan: 50 per bulan untuk
            // setiap Branch yang memiliki laporan pada quarter terpilih.
            $summaryBranchCount = $quarterBranchCounts
                ->filter(function ($item) {
                    return (int) $item->total > 0;
                })
                ->count();
        } else {
            $monthlyReports = (int) ($quarterBranchCounts->get($selectedBranch)->total ?? 0);
            $summaryBranchCount = 1;
        }

        $monthlyTarget = $quarterTarget * $summaryBranchCount;

        $remainingTarget = max(
            0,
            $monthlyTarget - $monthlyReports
        );

        $achievement = $monthlyTarget > 0
            ? round(($monthlyReports / $monthlyTarget) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Nama Bulan
        |--------------------------------------------------------------------------
        */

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
                /*
        |--------------------------------------------------------------------------
        | Riwayat Laporan per Bulan dan Branch
        |--------------------------------------------------------------------------
        */

        $reportCounts = HseReport::query()
            ->selectRaw(
                'MONTH(activity_date) as month_number,
                 TRIM(branch) as branch_name,
                 COUNT(*) as total'
            )
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', '>=', $startMonth)
            ->whereMonth('activity_date', '<=', $endMonth)
            ->whereNotNull('branch')
            ->whereRaw("TRIM(branch) != ''")
            ->groupByRaw(
                'MONTH(activity_date), TRIM(branch)'
            )
            ->get()
            ->keyBy(function ($item) {
                return $item->month_number . '|' . $item->branch_name;
            });

        /*
        |--------------------------------------------------------------------------
        | Membuat Riwayat Target per Branch
        |--------------------------------------------------------------------------
        */

        $monthlyHistory = collect();

        foreach ($selectedMonths as $monthNumber) {
            $monthName = $monthNames[$monthNumber];

            $branchesForMonth = $selectedBranch === 'all'
                ? $branchNames
                : $branchNames->filter(function ($branch) use ($selectedBranch) {
                    return $branch === $selectedBranch;
                })->values();

            $branchRows = $branchesForMonth
                ->map(function ($branch) use (
                    $reportCounts,
                    $monthNumber,
                    $targetPerBranch
                ) {
                    $key = $monthNumber . '|' . $branch;

                    $total = (int) (
                        $reportCounts->get($key)->total ?? 0
                    );

                    return [
                        'branch' => $branch,
                        'total' => $total,
                        'target' => $targetPerBranch,
                        'remaining' => max(
                            0,
                            $targetPerBranch - $total
                        ),
                        'achievement' => $targetPerBranch > 0
                            ? round(($total / $targetPerBranch) * 100, 1)
                            : 0,
                    ];
                })
                ->values();

            $monthlyHistory->push([
                'month_number' => $monthNumber,
                'month' => $monthName,
                'branches' => $branchRows,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Grafik Aktivitas Harian (Bulan Berjalan)
        |--------------------------------------------------------------------------
        */

        $dailyQuery = HseReport::query()
            ->selectRaw(
                'DAY(activity_date) as day, COUNT(*) as total'
            )
            ->whereBetween('activity_date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString(),
            ]);

        if ($selectedDailyBranch !== 'all') {
            $dailyQuery->whereRaw(
                'TRIM(branch) = ?',
                [$selectedDailyBranch]
            );
        }

        $dailyCounts = $dailyQuery
            ->groupByRaw('DAY(activity_date)')
            ->pluck('total', 'day');

        $daysInMonth = $now->daysInMonth;

        $dailyLabels = [];
        $dailyData = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dailyLabels[] = (string) $day;
            $dailyData[] = (int) ($dailyCounts->get($day) ?? 0);
        }

        /*
        |--------------------------------------------------------------------------
        | Total Laporan per Quarter (Q1-Q4) untuk Setiap Tahun yang Ada di Data
        |--------------------------------------------------------------------------
        */

        $quarterRows = HseReport::query()
            ->selectRaw(
                'YEAR(activity_date) as year_number,
                 QUARTER(activity_date) as quarter_number,
                 COUNT(*) as total'
            )
            ->whereNotNull('activity_date')
            ->groupByRaw('YEAR(activity_date), QUARTER(activity_date)')
            ->orderByRaw('YEAR(activity_date)')
            ->get();

        $quarterlyYears = $quarterRows
            ->pluck('year_number')
            ->map(fn ($y) => (int) $y)
            ->unique()
            ->sort()
            ->values();

        if ($quarterlyYears->isEmpty()) {
            $quarterlyYears = collect([(int) $year]);
        }

        // [tahun => [Q1, Q2, Q3, Q4]]
        $quarterlyData = $quarterlyYears->mapWithKeys(function ($y) use ($quarterRows) {
            $perQuarter = [];

            foreach ([1, 2, 3, 4] as $q) {
                $perQuarter[] = (int) $quarterRows
                    ->where('year_number', $y)
                    ->where('quarter_number', $q)
                    ->sum('total');
            }

            return [$y => $perQuarter];
        });

        /*
        |--------------------------------------------------------------------------
        | Kirim Data ke Dashboard
        |--------------------------------------------------------------------------
        */

        return view('reports.dashboard', [
            'targetPerBranch' => $targetPerBranch,

            'monthlyTarget' => $monthlyTarget,
            'monthlyReports' => $monthlyReports,
            'summaryBranchCount' => $summaryBranchCount,
            'remainingTarget' => $remainingTarget,
            'achievement' => $achievement,

            'branchProgress' => $branchProgress,

            'dailyLabels' => $dailyLabels,
            'dailyData' => $dailyData,

            'monthlyHistory' => $monthlyHistory,

            'branchNames' => $branchNames,
            'selectedBranch' => $selectedBranch,
            'selectedQuarter' => $selectedQuarter,
            'selectedMonths' => $selectedMonths,
            'quarterMonthCount' => $quarterMonthCount,
            'selectedDailyBranch' => $selectedDailyBranch,

            'quarterlyYears' => $quarterlyYears,
            'quarterlyData' => $quarterlyData,
        ]);
    }
}