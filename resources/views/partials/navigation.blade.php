<div class="sidebar-overlay" x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false" x-cloak></div>
<aside class="sidebar" :class="[collapsed ? 'collapsed' : '', mobileOpen ? 'mobile-open' : '']">
  <div style="padding:20px 18px 14px;border-bottom:1px solid var(--border);">
    <div style="display:flex;align-items:center;gap:10px;">
      <div
        style="width:36px;height:36px;background:var(--brand);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(5,150,105,0.3);">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24">
          <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2.2"
            stroke-linejoin="round" />
        </svg>
      </div>
      <div class="logo-text">
        <div style="font-size:15px;font-weight:800;color:var(--text);letter-spacing:-0.03em;">NexaDash</div>
        <div style="font-size:11px;color:var(--muted-light);">Starter Kit v2.0</div>
      </div>
    </div>
  </div>
  <nav style="flex:1;overflow-y:auto;padding:12px 10px;">
    <span class="section-label">Menu Utama</span>

    <a class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('dashboard') }}">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="7" height="7" rx="1.5" />
        <rect x="14" y="3" width="7" height="7" rx="1.5" />
        <rect x="3" y="14" width="7" height="7" rx="1.5" />
        <rect x="14" y="14" width="7" height="7" rx="1.5" />
      </svg>
      <span class="nav-label">Dashboard</span>
    </a>

    @if(auth()->user()->role === 'admin')

      <div class="nav-popup-wrap" x-data="{ open: false }">
        <a class="nav-item {{ request()->is('users') ? 'active' : '' }}" href="{{ url('users') }}">
          <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
          </svg>
          <span class="nav-label" style="flex:1;">Pengguna</span>
        </a>
      </div>

      <div class="nav-popup-wrap" x-data="{ open: false }">
        <a class="nav-item {{ request()->is('analytics') ? 'active' : '' }}" @click="open = !open"
          style="cursor:pointer;">
          <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M3 3v18h18" />
            <path d="M7 16l4-4 4 4 4-7" />
          </svg>
          <span class="nav-label" style="flex:1;">Analitik</span>
          <svg class="nav-arrow nav-label" :style="open && 'transform:rotate(180deg)'" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </a>
        <div class="sub-item-group" x-show="open" x-transition.opacity.duration.200ms>
          <a class="sub-item" href="{{ url('analytics') }}">Ikhtisar</a>
          <a class="sub-item" href="{{ url('analytics') }}">Laporan</a>
          <a class="sub-item" href="{{ url('analytics') }}">Realtime</a>
        </div>
        <div class="nav-popup">
          <div class="nav-popup-title">Analitik</div>
          <a class="nav-popup-item" href="{{ url('analytics') }}">Ikhtisar</a>
          <a class="nav-popup-item" href="{{ url('analytics') }}">Laporan</a>
          <a class="nav-popup-item" href="{{ url('analytics') }}">Realtime</a>
        </div>
      </div>

    @endif

    <a class="nav-item {{ request()->is('orders') ? 'active' : '' }}" href="{{ url('orders') }}">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" />
        <line x1="3" y1="6" x2="21" y2="6" />
        <path d="M16 10a4 4 0 01-8 0" />
      </svg>
      <span class="nav-label" style="flex:1;">Pesanan</span>
      <span class="nav-badge nav-label">12</span>
    </a>


    @if(auth()->user()->role === 'admin')
      <span class="section-label" style="margin-top:4px;">Antarmuka</span>

      <a class="nav-item {{ request()->is('components') ? 'active' : '' }}" href="{{ url('components') }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M12 2l9 4.5v9L12 20l-9-4.5v-9L12 2z" />
          <path d="M12 2v18M3 6.5l9 4.5 9-4.5" />
        </svg>
        <span class="nav-label">Komponen UI</span>
      </a>

      <a class="nav-item {{ request()->is('demo-components') ? 'active' : '' }}" href="{{ url('demo-components') }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="5" height="18" rx="1.5" />
          <rect x="10" y="3" width="5" height="12" rx="1.5" />
          <rect x="17" y="3" width="5" height="15" rx="1.5" />
        </svg>
        <span class="nav-label" style="flex:1;">Demo Komponen</span>
      </a>

      <a class="nav-item {{ request()->is('forms') ? 'active' : '' }}" href="{{ url('forms') }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <rect x="9" y="9" width="13" height="13" rx="2" />
          <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" />
        </svg>
        <span class="nav-label">Formulir</span>
      </a>

      <a class="nav-item {{ request()->is('pricing') ? 'active' : '' }}" href="{{ url('pricing') }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="1" x2="12" y2="23" />
          <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
        </svg>
        <span class="nav-label">Harga</span>
      </a>
    @endif

    <span class="section-label" style="margin-top:4px;">Akun</span>

    <a class="nav-item {{ request()->is('settings') ? 'active' : '' }}" href="{{ url('settings') }}">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="3" />
        <path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14" />
        <path d="M12 2v2M12 20v2M2 12h2M20 12h2" />
      </svg>
      <span class="nav-label">Pengaturan</span>
    </a>
  </nav>
  <div style="padding:14px 18px;border-top:1px solid var(--border);">
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="avatar"
        style="width:34px;height:34px;background:linear-gradient(135deg,var(--brand),var(--brand-mid));color:white;font-size:12px;flex-shrink:0;overflow:hidden;">
        @if(auth()->user()->foto_profile)
          <img src="{{ asset('storage/' . auth()->user()->foto_profile) }}" alt="Profile"
            style="width:100%;height:100%;object-fit:cover;">
        @else
          {{ substr(auth()->user()->name, 0, 1) }}{{ substr(strrchr(auth()->user()->name, ' '), 1, 1) ?: '' }}
        @endif
      </div>
      <div class="sidebar-footer-text" style="flex:1;min-width:0;">
        <div style="font-size:13px;font-weight:700;color:var(--text);">{{ auth()->user()->name }}</div>
        <div style="font-size:11px;color:var(--muted-light);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
          {{ auth()->user()->email }}
        </div>
      </div>
      <a href="{{ url('settings') }}" class="btn btn-icon btn-secondary sidebar-footer-text" style="padding:6px;">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
      </a>
    </div>
  </div>
</aside>

<div class="main-wrap" :class="collapsed && 'expanded'">

  <!-- ── Topbar ── -->
  <div class="topbar">
    <button @click="window.innerWidth <= 768 ? mobileOpen = !mobileOpen : collapsed = !collapsed"
      class="btn btn-icon btn-secondary">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M3 12h18M3 6h18M3 18h18" />
      </svg>
    </button>
    <div class="breadcrumb hide-on-mobile">
      <a style="color:var(--text); text-decoration:none;" href="{{ url('dashboard') }}">Beranda</a>
      <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path d="M9 18l6-6-6-6" />
      </svg>
      <span class="current">@yield('page_title', 'Dasbor')</span>
    </div>
   
    <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
      <!-- Theme Toggle -->
      <button @click="darkMode = !darkMode" class="btn btn-icon btn-secondary" title="Tema">
        <!-- Moon Icon (Show when Light Mode) -->
        <svg x-show="!darkMode" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor"
          stroke-width="2">
          <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
        </svg>
        <!-- Sun Icon (Show when Dark Mode) -->
        <svg x-show="darkMode" style="display:none;" width="17" height="17" fill="none" viewBox="0 0 24 24"
          stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="5" />
          <path
            d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
        </svg>
      </button>

      <!-- Notifications -->
      <div x-data="{ open: false }" style="position:relative;">
        <button @click="open = !open" class="btn btn-icon btn-secondary" style="position:relative;">
          <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
          </svg>
          <span class="notif-dot"></span>
        </button>
        <div x-show="open" @click.outside="open = false" x-transition class="dropdown" style="width:280px;">
          <div style="padding:10px 14px;font-size:14px;font-weight:700;">Notifikasi</div>
          <div style="height:1px;background:var(--border);margin:0 8px;"></div>
          <a class="dropdown-item" style="margin-top:4px;">
            <div style="width:8px;height:8px;background:var(--brand);border-radius:50%;flex-shrink:0;"></div>
            <div>
              <p style="font-size:13px;font-weight:500;">Pengguna baru terdaftar</p>
              <p style="font-size:11px;color:var(--muted-light);margin-top:1px;">2 menit yang lalu</p>
            </div>
          </a>
          <a class="dropdown-item">
            <div style="width:8px;height:8px;background:#f97316;border-radius:50%;flex-shrink:0;"></div>
            <div>
              <p style="font-size:13px;font-weight:500;">Pesanan #1042 selesai</p>
              <p style="font-size:11px;color:var(--muted-light);margin-top:1px;">18 menit yang lalu</p>
            </div>
          </a>
          <a class="dropdown-item">
            <div style="width:8px;height:8px;background:#ef4444;border-radius:50%;flex-shrink:0;"></div>
            <div>
              <p style="font-size:13px;font-weight:500;">Pembayaran #893 gagal</p>
              <p style="font-size:11px;color:var(--muted-light);margin-top:1px;">3 jam yang lalu</p>
            </div>
          </a>
        </div>
      </div>
      <div style="width:1px;height:24px;background:var(--border);"></div>
      <div x-data="{ open: false }" style="position:relative;">
        <div @click="open = !open"
          style="display:flex;align-items:center;gap:8px;padding:4px 8px;border-radius:10px;cursor:pointer;transition:background 0.15s;"
          @mouseenter="$el.style.background='var(--bg)'" @mouseleave="$el.style.background=''">
          <div class="avatar"
            style="width:30px;height:30px;background:linear-gradient(135deg,var(--brand),var(--brand-mid));color:white;font-size:11px;overflow:hidden;">
            @if(auth()->user()->foto_profile)
              <img src="{{ asset('storage/' . auth()->user()->foto_profile) }}" alt="Profile"
                style="width:100%;height:100%;object-fit:cover;">
            @else
              {{ substr(auth()->user()->name, 0, 1) }}{{ substr(strrchr(auth()->user()->name, ' '), 1, 1) ?: '' }}
            @endif
          </div>
          <span style="font-size:13px;font-weight:600;color:var(--text);">{{ auth()->user()->name }}</span>
          <svg :style="open && 'transform:rotate(180deg)'" style="transition:transform 0.2s;" width="13" height="13"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </div>
        <div x-show="open" @click.outside="open = false" x-transition class="dropdown" style="width:200px;">
          <a class="dropdown-item" href="{{ url('settings') }}"><svg width="15" height="15" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
              <circle cx="12" cy="7" r="4" />
            </svg>Profil Saya</a>
          <a class="dropdown-item" @click.prevent="$dispatch('open-alert-logout')">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>Keluar
          </a>
        </div>
      </div>
    </div>
  </div>