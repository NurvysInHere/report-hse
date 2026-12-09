@extends('layouts.app')
@section('title', 'Form Laporan HSE')
@section('content')
<section class="card hero">
    <h1>REPORT HARIAN KEGIATAN HSE</h1>
    <p>
        Formulir pelaporan kegiatan Health, Safety, and Environment.
        Lengkapi setiap bagian sebelum mengirim laporan.
    </p>

    <div class="progress">
        <div class="progress-fill" id="progressFill"></div>
    </div>

    <div class="step-indicator" id="stepIndicator">Langkah 1 dari 4</div>
</section>

<form
    id="hseForm"
    class="card"
    method="POST"
    action="{{ route('reports.store') }}"
    enctype="multipart/form-data"
>
    @csrf

    {{-- LANGKAH 1 --}}
    <section class="form-step">
        <h2>Informasi Email</h2>

        <div class="field">
            <label for="email">Alamat Email *</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', auth()->user()->email) }}"
                required
                maxlength="255"
                placeholder="nama@perusahaan.com"
            >
        </div>

        <label class="choice">
            <input
                type="checkbox"
                name="record_email"
                value="1"
                @checked(old('record_email'))
            >
            Rekam email untuk laporan ini
        </label>
    </section>

    {{-- LANGKAH 2 --}}
    <section class="form-step" hidden>
        <h2>Lokasi Organisasi</h2>
        <p>Pilih lokasi pelaporan yang sesuai.</p>

        @foreach ($locations as $location)
            <label class="choice">
                <input
                    type="radio"
                    name="location_type"
                    value="{{ $location }}"
                    @checked(old('location_type') === $location)
                    required
                >
                {{ $location }}
            </label>
        @endforeach
    </section>

    {{-- LANGKAH 3 --}}
    <section class="form-step" hidden>
        <h2>Detail Kegiatan</h2>

        <div class="field">
            <label for="activity_type">Tipe Kegiatan *</label>
            <select id="activity_type" name="activity_type" required>
                <option value="">-- Pilih tipe kegiatan --</option>
                @foreach ($activities as $activity)
                    <option
                        value="{{ $activity }}"
                        @selected(old('activity_type') === $activity)
                    >
                        {{ $activity }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="sub_activity_type">Sub Kegiatan *</label>
            <select
                id="sub_activity_type"
                name="sub_activity_type"
                required
                data-old="{{ old('sub_activity_type') }}"
            >
                <option value="">-- Pilih sub kegiatan --</option>
            </select>
        </div>

        <div class="field">
            <label for="activity_name">Nama Kegiatan *</label>
            <textarea
                id="activity_name"
                name="activity_name"
                maxlength="10000"
                required
                placeholder="Detail Kegiatan | Lokasi Kegiatan | STO / SO | Tanggal Kegiatan | PIC | Insight"
            >{{ old('activity_name') }}</textarea>

            <p class="hint">
                Contoh: Inspeksi keselamatan | Kantor Area | STO ABC |
                10/10/2026 | PIC: Tim HSE | Evaluasi kondisi area kerja.
            </p>
        </div>

        <div class="field">
            <label for="activity_date">Tanggal Kegiatan *</label>
            <input
                id="activity_date"
                type="date"
                name="activity_date"
                value="{{ old('activity_date', date('Y-m-d')) }}"
                max="{{ date('Y-m-d') }}"
                required
            >
        </div>

        
<div class="field">
    <label for="area">Area</label>
    <select name="area" id="area">
    <option value="">Pilih Area</option>

    @foreach ($areas as $area)
        <option
            value="{{ $area }}"
            @selected(old('area') === $area)
        >
            {{ $area }}
        </option>
    @endforeach
</select>
</div>

<div class="field">
    <label for="bod_1">BOD-1 *</label>
    <select name="bod_1" id="bod_1">
    <option value="">Pilih BOD-1</option>

    @foreach ($bodOptions as $bod)
        <option
            value="{{ $bod }}"
            @selected(old('bod_1') === $bod)
        >
            {{ $bod }}
        </option>
    @endforeach
</select>
</div>
    </section>

    {{-- LANGKAH 4 --}}
    <section class="form-step" hidden>
        <h2>Evidence dan Insight</h2>

        
<div class="field">
    <label for="branch">Branch *</label>
    <select name="branch" id="branch">
    <option value="">Pilih Branch</option>

    @foreach ($branches as $branch)
        <option
            value="{{ $branch }}"
            @selected(old('branch') === $branch)
        >
            {{ $branch }}
        </option>
    @endforeach
</select>
</div>


        <div class="field">
            <label for="evidence_file">Evidence *</label>
            <input
                id="evidence_file"
                name="evidence_file"
                type="file"
                accept=".jpg,.jpeg,.png,.pdf"
                required
            >
            <p class="hint">
                Format JPG, JPEG, PNG, atau PDF. Ukuran maksimal 1 MB.
            </p>
        </div>

        <div class="field">
            <label for="insight">Insight *</label>
            <textarea
                id="insight"
                name="insight"
                maxlength="10000"
                required
                placeholder="Tuliskan temuan, pembelajaran, evaluasi, atau tindak lanjut kegiatan."
            >{{ old('insight') }}</textarea>
        </div>
    </section>

    
<div class="actions">
    <button
        class="btn secondary"
        type="button"
        id="prevBtn"
        hidden
    >
        Kembali
    </button>

    <span style="flex: 1;"></span>

    <button
        class="btn"
        type="button"
        id="nextBtn"
    >
        Berikutnya
    </button>

    <button
        class="btn"
        type="submit"
        id="submitBtn"
        hidden
    >
        Kirim Laporan
    </button>
</div>

</form>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('hseForm');
    const steps = [...document.querySelectorAll('.form-step')];
    const progress = document.getElementById('progressFill');
    const indicator = document.getElementById('stepIndicator');
    const prev = document.getElementById('prevBtn');
    const next = document.getElementById('nextBtn');
    const submit = document.getElementById('submitBtn');

    let current = 0;

function renderStep() {
    steps.forEach((step, index) => {
        step.hidden = index !== current;
    });

    progress.style.width =
        ((current + 1) / steps.length * 100) + '%';

    indicator.textContent =
        `Langkah ${current + 1} dari ${steps.length}`;

    prev.hidden = current === 0;

    // Berikutnya hanya pada langkah 1–3
    next.style.display =
        current === steps.length - 1 ? 'none' : '';

    // Kirim hanya pada langkah 4
    submit.style.display =
        current === steps.length - 1 ? '' : 'none';
}

    function validCurrentStep() {
        const fields = steps[current].querySelectorAll(
            'input:not([type="checkbox"]), select, textarea'
        );

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    next.addEventListener('click', () => {
        if (!validCurrentStep()) return;

        current = Math.min(current + 1, steps.length - 1);
        renderStep();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    prev.addEventListener('click', () => {
        current = Math.max(current - 1, 0);
        renderStep();
    });

    form.addEventListener('submit', event => {
        if (!validCurrentStep()) {
            event.preventDefault();
            return;
        }

        submit.disabled = true;
        submit.textContent = 'Mengirim...';
    });

    // Daftar subkegiatan yang disediakan controller.
    const subActivities = @json($subActivities);
    const activity = document.getElementById('activity_type');
    const subActivity = document.getElementById('sub_activity_type');

    function updateSubActivities(selected = '') {
        const options = subActivities[activity.value] || [];

        subActivity.replaceChildren(new Option(
            '-- Pilih sub kegiatan --', ''
        ));

        options.forEach(value => {
            const option = new Option(value, value);
            option.selected = value === selected;
            subActivity.add(option);
        });
    }

    activity.addEventListener('change', () => updateSubActivities());
    updateSubActivities(subActivity.dataset.old || '');

    // Validasi ukuran file sebelum form dikirim.
    const evidence = document.getElementById('evidence_file');

    evidence.addEventListener('change', () => {
        const file = evidence.files[0];

        if (file && file.size > 1024 * 1024) {
            evidence.setCustomValidity('Ukuran file maksimal 1 MB.');
            evidence.reportValidity();
        } else {
            evidence.setCustomValidity('');
        }
    });

    renderStep();
})();
</script>
@endpush