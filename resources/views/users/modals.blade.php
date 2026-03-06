<!-- Modal Create -->
<template x-if="modalCreate">
    <div class="modal-overlay" @click.self="modalCreate = false" x-cloak>
        <div class="modal-box anim">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:22px;">
                    <div>
                        <h3 style="font-size:17px;font-weight:800;letter-spacing:-0.02em;">Tambah Pengguna Baru</h3>
                        <p style="font-size:13px;color:var(--muted);margin-top:3px;">Isi detail untuk membuat pengguna.
                        </p>
                    </div><button type="button" @click="modalCreate = false" class="btn btn-icon btn-secondary"
                        style="margin-top:-4px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg></button>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama
                            Lengkap</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg><input type="text" name="name" class="form-input has-left" required
                                placeholder="John Doe" />
                        </div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg><input type="email" name="email" class="form-input has-left" required
                                placeholder="john@example.com" /></div>
                    </div>
                    <div style="display:flex;gap:12px;">
                        <div style="flex:1;"><label
                                style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Peran</label>
                            <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg><select name="role" class="form-input has-left" required>
                                    <option value="">Pilih peran…</option>
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select></div>
                        </div>
                        <div style="flex:1;"><label
                                style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Status</label>
                            <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg><select name="status" class="form-input has-left" required>
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Tidak Aktif</option>
                                </select></div>
                        </div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Kata
                            Sandi</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0110 0v4" />
                            </svg><input type="password" name="password" class="form-input has-left" required
                                placeholder="********" /></div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Bio</label><textarea
                            name="bio" class="form-input" style="min-height:80px;resize:vertical;"
                            placeholder="Tulis bio singkat..."></textarea></div>
                </div>
                <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border);">
                    <button type="button" @click="modalCreate = false" class="btn btn-secondary"
                        style="flex:1;justify-content:center;">Batal</button><button type="submit"
                        class="btn btn-primary" style="flex:1;justify-content:center;"><svg width="15" height="15"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 5v14M5 12h14" />
                        </svg>Buat Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</template>

<!-- Modal Edit -->
<template x-if="modalEdit">
    <div class="modal-overlay" @click.self="modalEdit = false" x-cloak>
        <div class="modal-box anim">
            <form :action="`/users/${currentUser.id}`" method="POST">
                @csrf
                @method('PUT')
                <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:22px;">
                    <div>
                        <h3 style="font-size:17px;font-weight:800;letter-spacing:-0.02em;">Edit Pengguna</h3>
                        <p style="font-size:13px;color:var(--muted);margin-top:3px;">Perbarui detail pengguna <span
                                x-text="currentUser.name"></span>.</p>
                    </div><button type="button" @click="modalEdit = false" class="btn btn-icon btn-secondary"
                        style="margin-top:-4px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg></button>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Nama
                            Lengkap</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg><input type="text" name="name" x-model="currentUser.name" class="form-input has-left"
                                required />
                        </div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg><input type="email" name="email" x-model="currentUser.email"
                                class="form-input has-left" required /></div>
                    </div>
                    <div style="display:flex;gap:12px;">
                        <div style="flex:1;"><label
                                style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Peran</label>
                            <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg><select name="role" x-model="currentUser.role" class="form-input has-left"
                                    required>
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select></div>
                        </div>
                        <div style="flex:1;"><label
                                style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Status</label>
                            <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg><select name="status" x-model="currentUser.status" class="form-input has-left"
                                    required>
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Tidak Aktif</option>
                                </select></div>
                        </div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Kata
                            Sandi (Kosongkan jika tidak ingin diubah)</label>
                        <div class="input-wrap"><svg class="i-left" width="15" height="15" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0110 0v4" />
                            </svg><input type="password" name="password" class="form-input has-left"
                                placeholder="********" /></div>
                    </div>
                    <div><label
                            style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Bio</label><textarea
                            name="bio" x-model="currentUser.bio" class="form-input"
                            style="min-height:80px;resize:vertical;"></textarea></div>
                </div>
                <div style="display:flex;gap:10px;margin-top:22px;padding-top:18px;border-top:1px solid var(--border);">
                    <button type="button" @click="modalEdit = false" class="btn btn-secondary"
                        style="flex:1;justify-content:center;">Batal</button><button type="submit"
                        class="btn btn-primary" style="flex:1;justify-content:center;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</template>

<!-- Modal Delete -->
<template x-if="modalDelete">
    <div class="modal-overlay" @click.self="modalDelete = false" x-cloak>
        <div class="modal-box anim" style="max-width:400px;text-align:center;">
            <div
                style="width:60px;height:60px;background:#fee2e2;color:#ef4444;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <svg width="30" height="30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <h3 style="font-size:18px;font-weight:800;margin-bottom:8px;">Hapus Pengguna?</h3>
            <p style="font-size:14px;color:var(--muted);line-height:1.5;margin-bottom:20px;">Apakah Anda yakin ingin
                menghapus <span x-text="currentUser.name" style="font-weight:700;color:var(--text);"></span>? Tindakan
                ini tidak dapat
                dibatalkan.</p>
            <form :action="`/users/${currentUser.id}`" method="POST">
                @csrf
                @method('DELETE')

                <div style="text-align:left;margin-bottom:20px;">
                    <label
                        style="font-size:13px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Konfirmasi
                        Kata Sandi Anda</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0110 0v4" />
                        </svg>
                        <input type="password" name="password" class="form-input has-left" required
                            placeholder="Masukkan kata sandi Anda..." />
                    </div>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" @click="modalDelete = false" class="btn btn-secondary"
                        style="flex:1;justify-content:center;">Batal</button>
                    <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center;">Hapus
                        Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</template>