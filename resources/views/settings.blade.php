@extends('layouts.app')

@section('page_title', 'Pengaturan')

@section('content')
    <div style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pengaturan</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Kelola akun dan preferensi Anda.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <!-- Profile -->
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Informasi Profil</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Perbarui detail pribadi Anda.</p>
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div class="avatar" style="width:60px;height:60px;background:linear-gradient(135deg,#059669,#10b981);color:white;font-size:18px;font-weight:700;">JD</div>
                <div>
                    <button class="btn btn-secondary btn-sm" style="margin-bottom:6px;">Ganti Foto</button>
                    <p style="font-size:11px;color:var(--muted-light);">JPG, GIF atau PNG. Ukuran maks 2MB.</p>
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" class="form-input has-left" value="John Doe"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" class="form-input has-left" value="john@nexadash.io"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Peran</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <select class="form-input has-left">
                            <option selected>Administrator</option>
                            <option>Editor</option>
                            <option>Viewer</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Bio</label>
                    <textarea class="form-input" rows="3" style="resize:none;">Membangun produk luar biasa dengan NexaDash.</textarea>
                </div>
            </div>
            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);display:flex;gap:10px;">
                <button class="btn btn-primary">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                    Simpan Perubahan
                </button>
                <button class="btn btn-secondary">Batal</button>
            </div>
        </div>

        <!-- Notifications + Danger Zone -->
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card" style="padding:22px;">
                <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Notifikasi</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Pilih bagaimana Anda menerima peringatan.</p>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Notifikasi Email</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Terima pembaruan melalui email</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Notifikasi Push</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Terima peringatan push di browser</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Email Pemasaran</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Berita produk dan pembaruan</div>
                        </div>
                        <label class="toggle"><input type="checkbox"/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Peringatan Keamanan</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Upaya login dan perubahan</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                </div>
            </div>
            <div class="card" style="padding:22px;border:1px solid #fecaca;">
                <div style="font-size:15px;font-weight:700;color:#dc2626;margin-bottom:4px;">Zona Berbahaya</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Tindakan yang tidak dapat dibatalkan — lanjutkan dengan hati-hati.</p>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:#fff1f2;border-radius:10px;border:1px solid #fecaca;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#dc2626;">Hapus Akun</div>
                            <div style="font-size:12px;color:#f87171;">Hapus akun Anda dan semua data secara permanen.</div>
                        </div>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#92400e;">Atur Ulang Semua Pengaturan</div>
                            <div style="font-size:12px;color:#b45309;">Kembalikan semua pengaturan ke nilai default.</div>
                        </div>
                        <button class="btn btn-warning btn-sm">Atur Ulang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
