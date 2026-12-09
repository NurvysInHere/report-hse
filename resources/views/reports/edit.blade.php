@extends('layouts.app')
@section('content')
<div class="edit-page">
    <h2>Edit Laporan HSE</h2>

    <p>Ubah data laporan yang diperlukan, lalu simpan perubahan.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.update', $report->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $report->email) }}">

        <label>Lokasi</label>
        <select name="location_type" required>
            @foreach (['Head Office', 'Area', 'GM', 'PMO', 'Branch'] as $location)
                <option value="{{ $location }}"
                    @selected(old('location_type', $report->location_type) === $location)>
                    {{ $location }}
                </option>
            @endforeach
        </select>

        <label>Tipe Kegiatan</label>
        <input type="text" name="activity_type" required
            value="{{ old('activity_type', $report->activity_type) }}">

        <label>Sub Kegiatan</label>
        <input type="text" name="sub_activity_type"
            value="{{ old('sub_activity_type', $report->sub_activity_type) }}">

        <label>Nama Kegiatan</label>
        <textarea name="activity_name" required>{{ old('activity_name', $report->activity_name) }}</textarea>

        <label>Tanggal Kegiatan</label>
        <input type="date" name="activity_date" required
            value="{{ old('activity_date', $report->activity_date ? \Illuminate\Support\Carbon::parse($report->activity_date)->format('Y-m-d') : '') }}">

        <label>Area</label>
        <input type="text" name="area"
            value="{{ old('area', $report->area) }}">

        <label>BOD-1</label>
        <input type="text" name="bod_1"
            value="{{ old('bod_1', $report->bod_1) }}">

        <label>Branch</label>
        <input type="text" name="branch"
            value="{{ old('branch', $report->branch) }}">

        <label>Evidence (PDF/JPG/PNG, maks. 5 MB)</label>
        @if ($report->evidence_file)
            <p>File evidence saat ini sudah tersedia.</p>
        @endif
        <input type="file" name="evidence_file"
            accept=".pdf,.jpg,.jpeg,.png">

        <label>Insight</label>
        <textarea name="insight">{{ old('insight', $report->insight) }}</textarea>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('reports.history') }}">Batal</a>
    </form>
</div>
<style>
.edit-page{max-width:900px;margin:0 auto}
.edit-page h2{font-size:27px;font-weight:800;letter-spacing:-.04em;margin-bottom:7px}
.edit-page form{display:grid;grid-template-columns:1fr 1fr;gap:0 18px;background:#fff;border:1px solid #e5eaf0;border-radius:16px;padding:27px;box-shadow:0 12px 34px rgba(27,45,67,.055)}
.edit-page form label{margin:12px 0 7px;color:#34445a;font-size:13px;font-weight:700}
.edit-page form input,.edit-page form select,.edit-page form textarea{margin-bottom:8px}
.edit-page form textarea[name="activity_name"],.edit-page form textarea[name="insight"]{min-height:120px}
.edit-page form label:has(+ textarea),.edit-page form textarea{grid-column:1/-1}
.edit-page form button,.edit-page form a{align-self:center;margin-top:14px}
.edit-page form button{justify-self:start}
@media(max-width:650px){.edit-page form{grid-template-columns:1fr;padding:18px}.edit-page form label:has(+ textarea),.edit-page form textarea{grid-column:auto}}
</style>
@endsection
