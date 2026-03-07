@extends('layouts.app')

@section('page_title', 'Pengaturan')

@section('content')
    @push('styles')
        <style>
            .settings-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .danger-zone-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 14px;
                background: #fff1f2;
                border-radius: 10px;
                border: 1px solid #fecaca;
                flex-wrap: wrap;
                gap: 10px;
            }

            @media (max-width: 768px) {
                .settings-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush
    <div class="anim" style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pengaturan</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Kelola akun dan preferensi Anda.</p>
    </div>

    @if(session('success'))
        <div
            style="margin-bottom:20px;padding:12px 16px;background:var(--brand-light);border:1px solid var(--brand-mid);border-radius:10px;color:#065f46;font-size:14px;display:flex;align-items:center;gap:10px;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="anim settings-grid">
        <!-- Profile -->
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Informasi Profil</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Perbarui detail pribadi Anda.</p>

            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div class="avatar"
                    style="width:60px;height:60px;background:linear-gradient(135deg,var(--brand),var(--brand-mid));color:white;font-size:18px;font-weight:700;overflow:hidden;">
                    @if($user->foto_profile)
                        <img src="{{ asset('storage/' . $user->foto_profile) }}" alt="Profile"
                            style="width:100%;height:100%;object-fit:cover;">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(strrchr($user->name, ' '), 1, 1)) ?: '' }}
                    @endif
                </div>
                <div>
                    <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                        @csrf
                        <input type="file" name="foto_profile" id="foto_profile" style="display:none;"
                            onchange="document.getElementById('photoForm').submit();">
                        <button type="button" class="btn btn-secondary btn-sm" style="margin-bottom:6px;"
                            onclick="document.getElementById('foto_profile').click();">Ganti Foto</button>
                    </form>
                    <p style="font-size:11px;color:var(--muted-light);">JPG, GIF atau PNG. Ukuran maks 2MB.</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div>
                        <label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama
                            Lengkap</label>
                        <div class="input-wrap">
                            <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <input type="text" name="name" class="form-input has-left"
                                value="{{ old('name', $user->name) }}" required />
                        </div>
                        @error('name')<p style="color:#dc2626;font-size:11px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                        <div class="input-wrap">
                            <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            <input type="email" name="email" class="form-input has-left"
                                value="{{ old('email', $user->email) }}" required />
                        </div>
                        @error('email')<p style="color:#dc2626;font-size:11px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Peran</label>
                        <div class="input-wrap">
                            <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 11-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            <input type="text" class="form-input has-left" value="{{ ucfirst($user->role) }}" readonly
                                style="background:var(--bg-light);cursor:not-allowed;" />
                        </div>
                        <p style="font-size:11px;color:var(--muted-light);margin-top:4px;">Peran Anda tidak dapat diubah
                            sendiri.</p>
                    </div>
                    <div>
                        <label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Bio</label>
                        <textarea name="bio" class="form-input" rows="3"
                            style="resize:none;">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')<p style="color:#dc2626;font-size:11px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('settings') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>

        <!-- Notifications + Danger Zone -->
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card" style="padding:22px;">
                <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Notifikasi</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Pilih bagaimana Anda menerima peringatan.
                </p>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Notifikasi Email</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Terima pembaruan melalui
                                email</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked /><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Notifikasi Push</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Terima peringatan push di
                                browser</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked /><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                </div>
            </div>
            <div class="card" style="padding:22px;border:1px solid #fecaca;">
                <div style="font-size:15px;font-weight:700;color:#dc2626;margin-bottom:4px;">Zona Berbahaya</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Tindakan yang tidak dapat dibatalkan —
                    lanjutkan dengan hati-hati.</p>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div class="danger-zone-item">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#dc2626;">Hapus Akun</div>
                            <div style="font-size:12px;color:#f87171;">Hapus akun Anda dan semua data secara permanen.</div>
                        </div>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection