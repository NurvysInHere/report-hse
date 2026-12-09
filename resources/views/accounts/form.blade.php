@extends('layouts.app')

@section('title', $isEdit ? 'Edit Akun Staff' : 'Tambah Akun Staff')
@section('page-heading', $isEdit ? 'Edit Akun Staff' : 'Tambah Akun Staff')

@section('content')
<section class="card" style="max-width:760px">
    <div style="margin-bottom:24px">
        <h1>{{ $isEdit ? 'Edit Akun Staff' : 'Tambah Akun Staff' }}</h1>
        <p style="margin:5px 0 0">{{ $isEdit ? 'Perbarui informasi akun Staff.' : 'Buat akun baru dengan hak akses Staff.' }}</p>
    </div>

    <form method="POST" action="{{ $isEdit ? route('staff-accounts.update', $staff) : route('staff-accounts.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="field">
            <label for="nip">NIP <span style="color:#c34e55">*</span></label>
            <input id="nip" name="nip" type="text" maxlength="30" value="{{ old('nip', $staff->nip) }}" required autocomplete="off">
            @error('nip')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="name">Nama Lengkap <span style="color:#c34e55">*</span></label>
            <input id="name" name="name" type="text" maxlength="255" value="{{ old('name', $staff->name) }}" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="email">Email <span class="muted">(Opsional)</span></label>
            <input id="email" name="email" type="email" maxlength="255" value="{{ old('email', $staff->email) }}">
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password">Password {{ $isEdit ? '(Kosongkan jika tidak ingin mengubah)' : '' }} @unless($isEdit)<span style="color:#c34e55">*</span>@endunless</label>
            <input id="password" name="password" type="password" minlength="8" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
            <div class="hint">Minimal 8 karakter.</div>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
        </div>

        <div class="actions">
            <a class="btn secondary" href="{{ route('staff-accounts.index') }}">Kembali</a>
            <button class="btn" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun Staff' }}</button>
        </div>
    </form>
</section>
@endsection
