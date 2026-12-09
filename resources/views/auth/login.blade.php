@extends('layouts.app')
@section('title', 'Masuk | REPORT HSE')
@section('content')
<div class="hse-login-page">
    <div class="hse-login-shell">
        <section class="hse-login-intro">
            <div class="hse-brand">
                <span class="hse-logo-pill"><img src="{{ asset('images/logo-telkom-akses.png') }}" alt="Telkom Akses by Telkom Indonesia"></span>
                <span class="hse-brand-title">REPORT <b>HSE</b></span>
            </div>

            <div class="hse-intro-copy">
                <span class="hse-eyebrow"><i></i> INTERNAL REPORTING PORTAL</span>
                <h1>Keselamatan dimulai dari <em>kepedulian.</em></h1>
                <p>Kelola dan dokumentasikan kegiatan Health, Safety, and Environment dalam satu ruang kerja yang terintegrasi.</p>

                <div class="hse-feature-list">
                    <div class="hse-feature">
                        <span class="hse-feature-icon">✓</span>
                        <div><strong>Pencatatan terstruktur</strong><small>Dokumentasi kegiatan HSE lebih rapi dan terorganisir.</small></div>
                    </div>
                    <div class="hse-feature">
                        <span class="hse-feature-icon">▤</span>
                        <div><strong>Riwayat terpusat</strong><small>Akses kembali laporan kegiatan dengan lebih mudah.</small></div>
                    </div>
                    <div class="hse-feature">
                        <span class="hse-feature-icon">↗</span>
                        <div><strong>Monitoring kegiatan</strong><small>Pantau aktivitas dan pencapaian laporan HSE.</small></div>
                    </div>
                </div>
            </div>
            <div class="hse-intro-footer">
                <span>HEALTH</span><b>•</b><span>SAFETY</span><b>•</b><span>ENVIRONMENT</span>
                <small>WORKPLACE SAFETY STARTS WITH US</small>
            </div>
            <div class="hse-orb hse-orb-one"></div>
            <div class="hse-orb hse-orb-two"></div>
        </section>

        <section class="hse-login-panel">
            <div class="hse-mobile-brand"><img src="{{ asset('images/logo-telkom-akses.png') }}" alt="Telkom Akses by Telkom Indonesia"><strong>REPORT HSE</strong></div>
            <div class="hse-form-wrap">
                <div class="hse-form-heading">
                    <span class="hse-welcome-tag">SELAMAT DATANG</span>
                    <h2>Masuk ke akun Anda</h2>
                    <p>Silakan masukkan NIP dan password untuk melanjutkan.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="hse-form">
                    @csrf
                    <div class="hse-input-group">
                        <label for="nip">NIP <span>*</span></label>
                        <div class="hse-input-wrap">
                            <span class="hse-input-icon">▣</span>
                            <input id="nip" name="nip" type="text" value="{{ old('nip') }}"
                                autocomplete="username" maxlength="30" required autofocus
                                placeholder="Masukkan Nomor Induk Pegawai">
                        </div>
                        @error('nip')<small class="hse-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="hse-input-group">
                        <label for="password">Password <span>*</span></label>
                        <div class="hse-input-wrap">
                            <span class="hse-input-icon">▤</span>
                            <input id="password" name="password" type="password"
                                autocomplete="current-password" required placeholder="Masukkan password">
                            <button class="hse-toggle-password" type="button" id="togglePassword" aria-label="Tampilkan password">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="hse-submit">
                        <span>Masuk ke Dashboard</span><span class="hse-submit-arrow">→</span>
                    </button>
                </form>
            </div>

            <footer class="hse-panel-footer">
                <span>© {{ date('Y') }} TELKOM AKSES · REPORT HSE</span>
                <span>INTERNAL USE ONLY</span>
            </footer>
        </section>
    </div>
</div>

<style>
    body:has(.hse-login-page){background:#F5F5F6}
    body:has(.hse-login-page) .container{width:100%;max-width:none;margin:0;padding:0}
    body:has(.hse-login-page) .alert{width:min(1180px,calc(100% - 36px));margin:18px auto 0}
    .hse-login-page{min-height:100vh;padding:34px 22px;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle at 15% 15%,#FBE3E3 0,transparent 30%),#F5F5F6}
    .hse-login-shell{position:relative;display:grid;grid-template-columns:1.02fr .98fr;width:min(1120px,100%);min-height:680px;background:#fff;border:1px solid #e4ebed;border-radius:26px;overflow:hidden;box-shadow:0 28px 80px rgba(20,48,62,.13)}
    .hse-login-intro{position:relative;isolation:isolate;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:42px 48px 34px;background:linear-gradient(145deg,#6E0F12 0%,#A81A1D 48%,#D12427 100%);color:#fff}
    .hse-login-intro:before{content:"";position:absolute;z-index:-1;width:440px;height:440px;border:1px solid rgba(255,255,255,.09);border-radius:50%;right:-205px;top:110px;box-shadow:0 0 0 38px rgba(255,255,255,.025),0 0 0 78px rgba(255,255,255,.02)}
    .hse-brand{display:flex;align-items:center;gap:12px;color:#fff;font-size:17px;font-weight:600;letter-spacing:.12em}
    .hse-brand b{color:#FFC9CA}
    .hse-brand-icon{display:grid;place-items:center;width:42px;height:42px;border:1px solid rgba(112,224,207,.35);border-radius:14px;background:rgba(87,201,183,.13);color:#77e0ce;font-size:23px}
    .hse-intro-copy{position:relative;z-index:1;margin:62px 0 48px;max-width:460px}
    .hse-eyebrow,.hse-welcome-tag{display:inline-flex;align-items:center;gap:9px;color:#FFD0D1;font-size:10px;font-weight:800;letter-spacing:.17em}
    .hse-eyebrow i{width:7px;height:7px;border-radius:50%;background:#FFD0D1;box-shadow:0 0 0 5px rgba(255,208,209,.18)}
    .hse-intro-copy h1{max-width:430px;margin:23px 0 17px;color:#fff;font-size:clamp(34px,4vw,48px);line-height:1.13;letter-spacing:-.045em;font-weight:800}
    .hse-intro-copy h1 em{color:#FFD0D1;font-style:normal}
    .hse-intro-copy>p{max-width:410px;margin:0;color:#F6DADA;font-size:14px;line-height:1.85}
    .hse-feature-list{display:grid;gap:20px;margin-top:39px}
    .hse-feature{display:flex;align-items:center;gap:14px}
    .hse-feature-icon{flex:0 0 38px;width:38px;height:38px;display:grid;place-items:center;border:1px solid rgba(255,255,255,.28);border-radius:12px;background:rgba(255,255,255,.12);color:#fff;font-size:17px;font-weight:800}
    .hse-feature strong{display:block;color:#f4fbfa;font-size:13px;font-weight:700}
    .hse-feature small{display:block;margin-top:3px;color:#F1CFCF;font-size:11px;line-height:1.5}
    .hse-intro-footer{position:relative;z-index:1;display:flex;align-items:center;gap:9px;flex-wrap:wrap;color:#F6DADA;font-size:9px;font-weight:800;letter-spacing:.15em}
    .hse-intro-footer b{color:#FFD0D1}
    .hse-intro-footer small{flex-basis:100%;margin-top:8px;color:#EBB9BA;font-size:9px;letter-spacing:.12em}
    .hse-orb{position:absolute;z-index:-1;border-radius:50%;pointer-events:none}
    .hse-orb-one{width:180px;height:180px;right:-70px;bottom:90px;background:rgba(255,255,255,.08);filter:blur(2px)}
    .hse-orb-two{width:90px;height:90px;right:65px;top:85px;border:1px solid rgba(255,255,255,.08)}
    .hse-login-panel{display:flex;flex-direction:column;justify-content:center;padding:64px clamp(35px,6vw,76px) 27px;background:#fff}
    .hse-form-wrap{width:100%;max-width:380px;margin:0 auto}
    .hse-mobile-brand{display:none}
    .hse-form-heading{margin-bottom:36px}
    .hse-welcome-tag{color:#D12427;font-size:10px}
    .hse-form-heading h2{margin:13px 0 8px;color:#3F3E3E;font-size:29px;line-height:1.2;letter-spacing:-.04em;font-weight:800}
    .hse-form-heading p{margin:0;color:#84919e;font-size:13px;line-height:1.7}
    .hse-form{display:grid;gap:23px}
    .hse-input-group label{margin:0 0 9px;color:#4A4F57;font-size:12px;font-weight:800}
    .hse-input-group label span{color:#d46b6b}
    .hse-input-wrap{position:relative;display:flex;align-items:center}
    .hse-input-wrap input{height:53px;padding:0 54px 0 44px;border:1px solid #dfe7e9;border-radius:12px;background:#fbfcfc;color:#3F4650;font-size:13px;box-shadow:none}
    .hse-input-wrap input::placeholder{color:#aab5bd}
    .hse-input-wrap input:focus{border-color:#E58588;background:#fff;box-shadow:0 0 0 4px rgba(209,36,39,.12);outline:none}
    .hse-input-icon{position:absolute;left:15px;z-index:1;color:#8ca0aa;font-size:15px}
    .hse-toggle-password{position:absolute;right:12px;padding:6px 7px;border:0;background:transparent;color:#D12427;font:inherit;font-size:11px;font-weight:800;cursor:pointer}
    .hse-field-error{display:block;margin-top:7px;color:#bf424b;font-size:11px}
    .hse-submit{width:100%;height:53px;display:flex;align-items:center;justify-content:space-between;padding:0 18px 0 20px;border:0;border-radius:12px;background:linear-gradient(100deg,#A81A1D,#D12427);color:#fff;font:inherit;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 10px 20px rgba(209,36,39,.22);transition:transform .18s,box-shadow .18s,filter .18s}
    .hse-submit:hover{transform:translateY(-2px);filter:brightness(1.04);box-shadow:0 13px 24px rgba(209,36,39,.28)}
    .hse-submit-arrow{display:grid;place-items:center;width:28px;height:28px;border-radius:9px;background:rgba(255,255,255,.16);font-size:18px}
    .hse-login-note{display:flex;align-items:flex-start;gap:10px;margin-top:28px;padding:13px 14px;border:1px solid #F1E3E3;border-radius:11px;background:#FBF6F6}
    .hse-note-icon{flex:0 0 18px;width:18px;height:18px;display:grid;place-items:center;border-radius:50%;background:#FBE3E3;color:#D12427;font-size:11px;font-weight:800}
    .hse-login-note p{margin:0;color:#74858d;font-size:10px;line-height:1.65}
    .hse-panel-footer{display:flex;justify-content:space-between;gap:12px;max-width:380px;width:100%;margin:54px auto 0;padding-top:17px;border-top:1px solid #edf0f1;color:#a2adb4;font-size:9px;font-weight:800;letter-spacing:.1em}
    @media(max-width:820px){.hse-login-page{padding:20px 14px}.hse-login-shell{grid-template-columns:1fr;max-width:520px;min-height:0}.hse-login-intro{display:none}.hse-login-panel{padding:35px 34px 23px}.hse-mobile-brand{display:flex;align-items:center;gap:10px;margin-bottom:40px;color:#3F3E3E;font-size:14px;letter-spacing:.08em}.hse-mobile-brand .hse-brand-icon{width:36px;height:36px;background:#FBE3E3;color:#D12427;border-color:#F4CFCF}.hse-panel-footer{margin-top:38px}}
    @media(max-width:420px){.hse-login-panel{padding:25px 21px 20px}.hse-form-heading h2{font-size:25px}.hse-mobile-brand{margin-bottom:32px}.hse-panel-footer{font-size:8px}}
    .hse-brand{letter-spacing:.12em}
    .hse-logo-pill{display:inline-flex;align-items:center;padding:10px 16px;border-radius:14px;background:#fff;box-shadow:0 8px 22px rgba(60,0,0,.22)}
    .hse-logo-pill img{display:block;height:44px;width:auto}
    .hse-brand-title{font-size:13px;font-weight:700}
    .hse-brand{flex-direction:column;align-items:flex-start;gap:14px}
    .hse-mobile-brand img{display:block;height:38px;width:auto}
    @media(max-width:820px){.hse-mobile-brand{flex-direction:column;align-items:flex-start;gap:10px}}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        if (toggle && password) {
            toggle.addEventListener('click', function () {
                const isHidden = password.type === 'password';
                password.type = isHidden ? 'text' : 'password';
                toggle.textContent = isHidden ? 'Sembunyi' : 'Lihat';
                toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        }
    });
</script>
@endsection
