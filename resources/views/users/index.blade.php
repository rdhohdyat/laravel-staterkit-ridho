@extends('layouts.app')

@section('title', 'Pengguna — NexaDash')

@section('page_title', 'Pengguna')

@section('content')
@push('styles')
<style>
  .users-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px; }
  .users-stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
  .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; }
  @media (max-width: 768px) {
    .users-stats-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush
    <div x-data="{ 
                              modalCreate: false, 
                              modalEdit: false, 
                              modalDelete: false,
                              currentUser: { id: '', name: '', email: '', role: '', status: '', bio: '' }
                          }">
        <div class="anim users-header">
            <div>
                <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Pengguna</h1>
                <p style="color:var(--muted);font-size:14px;margin-top:4px;">Kelola pengguna platform Anda.</p>
            </div>
            <button @click="modalCreate = true" class="btn btn-primary"><svg width="15" height="15" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14" />
                </svg>Tambah Pengguna</button>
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

        @if($errors->any())
            <div
                style="padding:12px 16px;background:#fff1f2;color:#e11d48;border:1px solid #fecdd3;border-radius:12px;margin-bottom:16px;font-size:14px;font-weight:500;">
                <ul style="margin:0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="anim users-stats-grid">
            <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <div class="stat-icon" style="background:#eff6ff;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 00-3-3.87" />
                        <path d="M16 3.13a4 4 0 010 7.75" />
                    </svg>
                </div>
                <div>
                    <div style="font-size:22px;font-weight:800;">{{ $totalUsers ?? 0 }}</div>
                    <div style="font-size:13px;color:var(--muted);">Total Pengguna</div>
                </div>
            </div>
            <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <div class="stat-icon" style="background:var(--brand-light);">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2">
                        <path d="M20 7l-8 8-4-4" />
                    </svg>
                </div>
                <div>
                    <div style="font-size:22px;font-weight:800;">{{ $activeUsers ?? 0 }}</div>
                    <div style="font-size:13px;color:var(--muted);">Pengguna Aktif</div>
                </div>
            </div>
            <div class="card" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <div class="stat-icon" style="background:#fff1f2;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </div>
                <div>
                    <div style="font-size:22px;font-weight:800;">{{ $inactiveUsers ?? 0 }}</div>
                    <div style="font-size:13px;color:var(--muted);">Tidak Aktif</div>
                </div>
            </div>
        </div>

        <div  class="card anim" style="overflow:hidden; border-radius: 25px;">
            <form action="{{ route('users.index') }}" method="GET"
                style="display:flex;flex-wrap:wrap;gap:12px; padding:15px 20px;" id="filterForm">
                <div class="input-wrap" style="flex:1;min-width:180px;">
                    <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input has-left"
                        placeholder="Cari pengguna..." oninput="this.form.submit()" />
                </div>
                <div class="input-wrap" style="min-width:130px;">
                    <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z" />
                    </svg>
                    <select name="role" class="form-input has-left" onchange="this.form.submit()">
                        <option>Semua Peran</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="input-wrap" style="min-width:130px;">
                    <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <select name="status" class="form-input has-left" onchange="this.form.submit()">
                        <option>Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </form>
            <div class="table-responsive">
            <table style="width:100%;border-collapse:collapse;min-width:700px;">
                <thead>
                    <tr style="border-bottom:1px solid var(--border);background:var(--bg);">
                        <th
                            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
                            Pengguna</th>
                        <th
                            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
                            Peran</th>
                        <th
                            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
                            Status</th>
                        <th
                            style="text-align:left;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
                            Bergabung</th>
                        <th
                            style="text-align:right;padding:7px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;">
                            Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="tbl-row" style="border-bottom:1px solid var(--border);">
                            <td style="padding:5px 20px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div class="avatar"
                                        style="width:34px;height:34px;background:var(--brand-light);color:var(--brand);font-size:12px;text-transform:uppercase;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                        @if($user->foto_profile)
                                            <img src="{{ asset('storage/' . $user->foto_profile) }}" alt="{{ $user->name }}"
                                                style="width:100%;height:100%;object-fit:cover;">
                                        @else
                                            {{ substr($user->name, 0, 1) }}{{ substr(strrchr($user->name, ' '), 1, 1) ?: '' }}
                                        @endif
                                    </div>
                                    <div>
                                        <div style="font-size:13px;font-weight:600;">{{ $user->name }}</div>
                                        <div style="font-size:12px;color:var(--muted);">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding:5px 20px;"><span class="tag"
                                    style="{{ $user->role === 'admin' ? 'background:var(--brand-light);color:var(--brand);' : 'background:#f1f5f9;color:#475569;' }} text-transform:capitalize;">{{ $user->role }}</span>
                            </td>
                            <td style="padding:5px 20px;">
                                @if($user->status === 'active')
                                    <span class="badge badge-green"><span class="badge-dot"
                                            style="background:#16a34a;"></span>Aktif</span>
                                @else
                                    <span class="badge badge-red"><span class="badge-dot" style="background:#ef4444;"></span>Tidak
                                        Aktif</span>
                                @endif
                            </td>
                            <td style="padding:5px 20px;font-size:13px;color:var(--muted);">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td style="padding:5px 20px;text-align:right;">
                                <div style="display:flex;justify-content:flex-end;gap:8px;">
                                    <div class="tip">
                                        <button class="btn btn-icon btn-secondary"
                                            style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;"
                                            @click="currentUser = { id: '{{ $user->id }}', name: '{{ $user->name }}', email: '{{ $user->email }}', role: '{{ $user->role }}', status: '{{ $user->status }}', bio: '{{ $user->bio }}' }; modalEdit = true">
                                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path
                                                    d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </button>
                                        <span class="tip-box">Edit Pengguna</span>
                                    </div>
                                    <div class="tip">
                                        <button class="btn btn-icon btn-danger"
                                            style="border-radius:12px;width:34px;height:34px;padding:0;display:flex;align-items:center;justify-content:center;background:#fff1f2;color:#e11d48;border:1.5px solid #fecdd3;"
                                            @click="currentUser = { id: '{{ $user->id }}', name: '{{ $user->name }}' }; modalDelete = true">
                                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <span class="tip-box">Hapus Pengguna</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:40px 20px;text-align:center;color:var(--muted);font-size:14px;">Tidak
                                ada
                                pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <div style="padding:14px 20px;border-top:1px solid var(--border);">
                {{ $users->links('vendor.pagination.dash-simple') }}
            </div>
        </div>

        @include('users.modals')

    </div>
@endsection