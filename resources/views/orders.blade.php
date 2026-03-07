@extends('layouts.app')

@section('title', 'Pesanan — NexaDash')

@section('page_title', 'Pesanan')

@section('content')
  <div class="anim" style="margin-bottom:24px;">
    <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pesanan</h1>
    <p style="color:var(--muted);font-size:14px;margin-top:4px;">Lacak dan kelola semua pesanan.</p>
  </div>

  <div class="anim" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
    <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
      <div class="stat-icon" style="background:var(--brand-light);">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2">
          <path d="M20 7l-8 8-4-4" />
        </svg>
      </div>
      <div>
        <div style="font-size:22px;font-weight:800;">842</div>
        <div style="font-size:13px;color:var(--muted);">Selesai</div>
      </div>
    </div>
    <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
      <div class="stat-icon" style="background:#fff7ed;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#f97316" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <polyline points="12 6 12 12 16 14" />
        </svg>
      </div>
      <div>
        <div style="font-size:22px;font-weight:800;">127</div>
        <div style="font-size:13px;color:var(--muted);">Menunggu</div>
      </div>
    </div>
    <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
      <div class="stat-icon" style="background:#fff1f2;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </div>
      <div>
        <div style="font-size:22px;font-weight:800;">24</div>
        <div style="font-size:13px;color:var(--muted);">Dibatalkan</div>
      </div>
    </div>
  </div>

  <div  class="card anim" style="overflow:hidden; border-radius: 25px;">
    <div style="display:flex;flex-wrap:wrap;gap:12px; padding:15px 20px;">
      <div class="input-wrap" style="flex:1;min-width:180px;">
        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8" />
          <path d="M21 21l-4.35-4.35" />
        </svg>
        <input type="text" class="form-input has-left" placeholder="Cari pesanan..." />
      </div>
      <div class="input-wrap" style="min-width:130px;">
        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z" />
        </svg>
        <select class="form-input has-left">
          <option>Semua Status</option>
          <option>Selesai</option>
          <option>Menunggu</option>
          <option>Dibatalkan</option>
        </select>
      </div>
      <div class="input-wrap" style="min-width:130px;">
        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <polyline points="12 6 12 12 16 14" />
        </svg>
        <select class="form-input has-left">
          <option>Semua Tanggal</option>
          <option>Hari Ini</option>
          <option>7 Hari Terakhir</option>
          <option>Bulan Ini</option>
        </select>
      </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid var(--border);background:var(--bg);">
          <th
            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            ID Pesanan</th>
          <th
            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            Pelanggan</th>
          <th
            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            Jumlah</th>
          <th
            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            Status</th>
          <th
            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            Tanggal</th>
          <th
            style="text-align:right;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
            Tindakan</th>
        </tr>
      </thead>
      <tbody>
        <tr class="tbl-row" style="border-bottom:1px solid var(--border);">
          <td style="padding:5px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1042</td>
          <td style="padding:5px 20px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar"
                style="width:34px;height:34px;background:var(--brand-light);color:var(--brand);font-size:12px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;">
                JD</div>
              <div>
                <div style="font-size:13px;font-weight:600;">John Doe</div>
                <div style="font-size:12px;color:var(--muted-light);">john.doe@example.com</div>
              </div>
            </div>
          </td>
          <td style="padding:5px 20px;font-size:13px;font-weight:700;">$284.00</td>
          <td style="padding:5px 20px;"><span class="badge badge-green"><span class="badge-dot"
                style="background:#16a34a;"></span>Selesai</span></td>
          <td style="padding:5px 20px;font-size:13px;color:var(--muted);">Jul 6, 2025</td>
          <td style="padding:5px 20px;text-align:right;">
            <div style="display:flex;justify-content:flex-end;gap:8px;">
              <div class="tip">
                <button class="btn btn-icon btn-secondary"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
                <span class="tip-box">Lihat Detail</span>
              </div>
              <div class="tip">
                <button class="btn btn-icon btn-danger"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;background:#fff1f2;color:#e11d48;border:1.5px solid #fecdd3;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
                <span class="tip-box">Hapus Pesanan</span>
              </div>
            </div>
          </td>
        </tr>
        <tr class="tbl-row" style="border-bottom:1px solid var(--border);">
          <td style="padding:5px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1041</td>
          <td style="padding:5px 20px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar"
                style="width:34px;height:34px;background:#fff7ed;color:#f97316;font-size:12px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;">
                SA</div>
              <div>
                <div style="font-size:13px;font-weight:600;">Sarah Anderson</div>
                <div style="font-size:12px;color:var(--muted-light);">sarah.anderson@example.com</div>
              </div>
            </div>
          </td>
          <td style="padding:5px 20px;font-size:13px;font-weight:700;">$120.50</td>
          <td style="padding:5px 20px;"><span class="badge badge-orange"><span class="badge-dot"
                style="background:#f97316;"></span>Menunggu</span></td>
          <td style="padding:5px 20px;font-size:13px;color:var(--muted);">Jul 5, 2025</td>
          <td style="padding:5px 20px;text-align:right;">
            <div style="display:flex;justify-content:flex-end;gap:8px;">
              <div class="tip">
                <button class="btn btn-icon btn-secondary"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
                <span class="tip-box">Lihat Detail</span>
              </div>
              <div class="tip">
                <button class="btn btn-icon btn-danger"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;background:#fff1f2;color:#e11d48;border:1.5px solid #fecdd3;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
                <span class="tip-box">Hapus Pesanan</span>
              </div>
            </div>
          </td>
        </tr>
        <tr class="tbl-row" style="border-bottom:1px solid var(--border);">
          <td style="padding:5px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1040</td>
          <td style="padding:5px 20px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar"
                style="width:34px;height:34px;background:#fef2f2;color:#ef4444;font-size:12px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;">
                MK</div>
              <div>
                <div style="font-size:13px;font-weight:600;">Mike Kumar</div>
                <div style="font-size:12px;color:var(--muted-light);">mike.kumar@example.com</div>
              </div>
            </div>
          </td>
          <td style="padding:5px 20px;font-size:13px;font-weight:700;">$59.99</td>
          <td style="padding:5px 20px;"><span class="badge badge-red"><span class="badge-dot"
                style="background:#ef4444;"></span>Dibatalkan</span></td>
          <td style="padding:5px 20px;font-size:13px;color:var(--muted);">Jul 4, 2025</td>
          <td style="padding:5px 20px;text-align:right;">
            <div style="display:flex;justify-content:flex-end;gap:8px;">
              <div class="tip">
                <button class="btn btn-icon btn-secondary"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
                <span class="tip-box">Lihat Detail</span>
              </div>
              <div class="tip">
                <button class="btn btn-icon btn-danger"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;background:#fff1f2;color:#e11d48;border:1.5px solid #fecdd3;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
                <span class="tip-box">Hapus Pesanan</span>
              </div>
            </div>
          </td>
        </tr>
        <tr class="tbl-row">
          <td style="padding:5px 20px;font-size:13px;font-family:'Fira Mono';color:var(--brand);">#1039</td>
          <td style="padding:5px 20px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar"
                style="width:34px;height:34px;background:#eff6ff;color:#3b82f6;font-size:12px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;">
                AL</div>
              <div>
                <div style="font-size:13px;font-weight:600;">Alex Lee</div>
                <div style="font-size:12px;color:var(--muted-light);">alex.lee@example.com</div>
              </div>
            </div>
          </td>
          <td style="padding:5px 20px;font-size:13px;font-weight:700;">$499.00</td>
          <td style="padding:5px 20px;"><span class="badge badge-green"><span class="badge-dot"
                style="background:#16a34a;"></span>Selesai</span></td>
          <td style="padding:5px 20px;font-size:13px;color:var(--muted);">Jul 3, 2025</td>
          <td style="padding:5px 20px;text-align:right;">
            <div style="display:flex;justify-content:flex-end;gap:8px;">
              <div class="tip">
                <button class="btn btn-icon btn-secondary"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
                <span class="tip-box">Lihat Detail</span>
              </div>
              <div class="tip">
                <button class="btn btn-icon btn-danger"
                  style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;background:#fff1f2;color:#e11d48;border:1.5px solid #fecdd3;">
                  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
                <span class="tip-box">Hapus Pesanan</span>
              </div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="padding:14px 20px;border-top:1px solid var(--border);">
      {{-- pagination --}}
    </div>
  </div>
@endsection