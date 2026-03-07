@extends('layouts.app')

@section('page_title', 'Komponen UI')

@section('content')
    <div style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Komponen UI</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Semua komponen yang dapat digunakan kembali di satu tempat.</p>
    </div>

    <!-- Buttons -->
    <div class="card" style="padding:22px;margin-bottom:16px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Tombol</div>
        <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Semua varian dengan dukungan ikon.</p>
        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
            <button class="btn btn-primary"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>Utama</button>
            <button class="btn btn-secondary">Sekunder</button>
            <button class="btn btn-success"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Sukses</button>
            <button class="btn btn-danger"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Bahaya</button>
            <button class="btn btn-warning"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>Peringatan</button>
            <button class="btn btn-primary" disabled>Dinonaktifkan</button>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <button class="btn btn-primary btn-sm">Kecil</button>
            <button class="btn btn-primary">Default</button>
            <button class="btn btn-primary btn-lg">Besar</button>
            <button class="btn btn-icon btn-primary"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg></button>
            <button class="btn btn-icon btn-secondary"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg></button>
        </div>
    </div>

    <!-- Badges + Toggles -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Lencana & Tag</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Indikator status.</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                <span class="badge badge-blue"><span class="badge-dot" style="background:#2563eb;"></span>Info</span>
                <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>Aktif</span>
                <span class="badge badge-red"><span class="badge-dot" style="background:#e11d48;"></span>Error</span>
                <span class="badge badge-orange"><span class="badge-dot" style="background:#ea580c;"></span>Menunggu</span>
                <span class="badge badge-purple">Premium</span>
                <span class="badge badge-gray">Draft</span>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <span class="tag" style="background:var(--brand-light);color:var(--brand);">React</span>
                <span class="tag" style="background:#fff7ed;color:#f97316;">Node.js</span>
                <span class="tag" style="background:#f5f3ff;color:#7c3aed;">Python</span>
                <span class="tag" style="background:var(--brand-light);color:#16a34a;">MongoDB</span>
                <span class="tag" style="background:#f1f5f9;color:#475569;">Tailwind</span>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Toggle & Kotak Centang</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Elemen kontrol formulir.</p>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Notifikasi Email</span>
                    <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Peringatan Push</span>
                    <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Fitur Beta</span>
                    <label class="toggle"><input type="checkbox"/><span class="toggle-slider"></span></label>
                </div>
            </div>
            <div style="height:1px;background:var(--border);margin:16px 0;"></div>
            <div style="display:flex;gap:16px;">
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;" checked/> Baca</label>
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;" checked/> Tulis</label>
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;"/> Hapus</label>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="card" style="padding:22px;margin-bottom:16px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Peringatan</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#1d4ed8;">Informasi</p>
                    <p style="font-size:12px;color:#3b82f6;margin-top:1px;">Akun Anda telah berhasil diverifikasi.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:var(--brand-light);border:1px solid #bbf7d0;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path d="M20 7l-8 8-4-4"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#166534;">Sukses</p>
                    <p style="font-size:12px;color:#16a34a;margin-top:1px;">Perubahan Anda telah berhasil disimpan.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#92400e;">Peringatan</p>
                    <p style="font-size:12px;color:#d97706;margin-top:1px;">Langganan Anda akan berakhir dalam 3 hari.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#fff1f2;border:1px solid #fecdd3;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#9f1239;">Error</p>
                    <p style="font-size:12px;color:#e11d48;margin-top:1px;">Pembayaran gagal. Harap perbarui metode pembayaran Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tooltips + Avatars + File Upload + Code -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Tooltips</div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <div class="tip"><button class="btn btn-secondary">Arahkan saya</button><span class="tip-box">Ini adalah tooltip!</span></div>
                <div class="tip"><button class="btn btn-primary">Simpan</button><span class="tip-box">Ctrl + S</span></div>
                <div class="tip"><button class="btn btn-danger btn-icon"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button><span class="tip-box">Hapus</span></div>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Avatars</div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                <div class="avatar" style="width:36px;height:36px;background:var(--brand-light);color:var(--brand);font-size:13px;">JD</div>
                <div class="avatar" style="width:36px;height:36px;background:#fff7ed;color:#f97316;font-size:13px;">MK</div>
                <div class="avatar" style="width:36px;height:36px;background:var(--brand-light);color:#16a34a;font-size:13px;">AL</div>
            </div>
            <div style="display:flex;">
                <div class="avatar" style="width:32px;height:32px;background:var(--brand-light);color:var(--brand);font-size:11px;border:2px solid white;z-index:4;">JD</div>
                <div class="avatar" style="width:32px;height:32px;background:#fff7ed;color:#f97316;font-size:11px;border:2px solid white;margin-left:-8px;z-index:2;">MK</div>
                <div class="avatar" style="width:32px;height:32px;background:#f1f5f9;color:var(--muted);font-size:10px;border:2px solid white;margin-left:-8px;z-index:1;">+9</div>
            </div>
            <p style="font-size:11px;color:var(--muted-light);margin-top:6px;">Avatar grup bertumpuk</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Unggah File</div>
            <div class="upload-zone">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="var(--brand)" stroke-width="1.5" style="margin:0 auto 10px;display:block;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                <p style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:4px;">Seret & lepas file di sini</p>
                <p style="font-size:12px;color:var(--muted);">atau <span style="color:var(--brand);cursor:pointer;font-weight:600;">cari untuk mengunggah</span></p>
                <p style="font-size:11px;color:var(--muted-light);margin-top:6px;">PNG, JPG, PDF hingga 10MB</p>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Blok Kode</div>
            <div class="code-block">
                <span class="cm">// Contoh panggilan API</span><br>
                <span class="kw">const</span> response = <span class="kw">await</span> fetch(<span class="str">'/api/users'</span>, {<br>
                &nbsp;&nbsp;method: <span class="str">'POST'</span>,<br>
                &nbsp;&nbsp;headers: { <span class="str">'Content-Type'</span>: <span class="str">'application/json'</span> },<br>
                &nbsp;&nbsp;body: JSON.stringify({ name, email })<br>
                });<br>
                <span class="kw">const</span> data = <span class="kw">await</span> response.json();
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <div class="card anim anim-4" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Status Pemuatan (Skeleton)</div>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;align-items:center;gap:10px;"><div class="skeleton" style="width:36px;height:36px;border-radius:50%;flex-shrink:0;"></div><div style="flex:1;"><div class="skeleton" style="height:12px;width:60%;margin-bottom:6px;"></div><div class="skeleton" style="height:10px;width:40%;"></div></div></div>
          <div style="display:flex;align-items:center;gap:10px;"><div class="skeleton" style="width:36px;height:36px;border-radius:50%;flex-shrink:0;"></div><div style="flex:1;"><div class="skeleton" style="height:12px;width:75%;margin-bottom:6px;"></div><div class="skeleton" style="height:10px;width:50%;"></div></div></div>
          <div class="skeleton" style="height:36px;width:100%;border-radius:10px;margin-top:4px;"></div>
        </div>
      </div>
    </div>
@endsection
