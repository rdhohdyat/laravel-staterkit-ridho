@extends('layouts.app')

@section('page_title', 'Formulir')

@section('content')
    <div style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Formulir</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Semua jenis input dengan gaya dan ikon yang konsisten.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Input Teks</div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" class="form-input has-left" placeholder="John Doe"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" class="form-input has-left" placeholder="john@example.com"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Kata Sandi</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" class="form-input has-left has-right" placeholder="••••••••"/>
                        <svg class="i-right" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Telepon</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .93h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 15.93v1z"/></svg>
                        <input type="tel" class="form-input has-left" placeholder="+62 812 0000 0000"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Dinonaktifkan</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                        <input type="text" class="form-input has-left" placeholder="Tidak dapat diedit" disabled/>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Input Lainnya</div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Negara</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                        <select class="form-input has-left">
                            <option>Indonesia</option>
                            <option>USA</option>
                            <option>Japan</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Tanggal</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <input type="date" class="form-input has-left"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Cari</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="search" class="form-input has-left" placeholder="Cari..."/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Pesan</label>
                    <div class="input-wrap" style="position:relative;">
                        <svg style="position:absolute;left:12px;top:13px;color:var(--muted-light);pointer-events:none;" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                        <textarea class="form-input has-left" rows="3" placeholder="Ketik pesan..." style="padding-top:11px;resize:none;"></textarea>
                    </div>
                </div>
                <div style="display:flex;gap:14px;flex-wrap:wrap;">
                    <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="radio" name="role" style="accent-color:var(--brand);width:15px;height:15px;" checked/> Admin</label>
                    <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="radio" name="role" style="accent-color:var(--brand);width:15px;height:15px;"/> Editor</label>
                    <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="radio" name="role" style="accent-color:var(--brand);width:15px;height:15px;"/> Viewer</label>
                </div>
            </div>
        </div>
    </div>
    <div class="card" style="padding:22px;margin-top:16px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Tindakan Formulir</div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <button class="btn btn-primary btn-lg">
                <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Perubahan
            </button>
            <button class="btn btn-secondary btn-lg">Batal</button>
            <button class="btn btn-danger btn-lg">
                <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
                Atur Ulang
            </button>
        </div>
    </div>
@endsection
