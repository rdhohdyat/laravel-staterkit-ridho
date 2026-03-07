<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dasbor — NexaDash')</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Fira+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/_shared.css') }}" />
    @stack('styles')
</head>

<body :data-theme="darkMode ? 'dark' : 'light'" x-data="{ 
          darkMode: localStorage.getItem('theme-dark') === 'true' 
      }" x-init="$watch('darkMode', val => localStorage.setItem('theme-dark', val))">
    <div class="layout" x-data="{ 
        collapsed: localStorage.getItem('sidebar-collapsed') === 'true', 
        mobileOpen: false,
        modal: false 
     }" x-init="$watch('collapsed', value => localStorage.setItem('sidebar-collapsed', value))"
        @keydown.escape.window="modal = false; mobileOpen = false">
        <div style="flex:1;display:flex;flex-direction:column;min-width:0;">
            @include('partials.navigation')

            <main style="padding:5px;flex:1;">
                @if(session('error'))
                    <x-alert type="error" title="Akses Ditolak" style="margin-bottom: 20px;">
                        {{ session('error') }}
                    </x-alert>
                @endif

                @if(session('success'))
                    <x-toast type="success"
                        x-init="$nextTick(() => { $dispatch('notify', { message: '{{ session('success') }}', type: 'success' }) })" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <x-modal-alert id="logout" type="error" title="Keluar dari Sesi?">
        <p>Anda akan keluar dari akun <strong>{{ auth()->user()->name }}</strong>. Anda perlu memasukkan kembali email
            dan kata sandi untuk mengakses dasbor.</p>

        <x-slot name="actions">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%;">
                <button @click="$dispatch('close-alert-logout')" class="btn btn-secondary"
                    style="justify-content: center;">
                    Batal
                </button>

                <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="btn btn-danger" style="background:#ef4444; color:white; justify-content: center;">
                    Ya, Keluar
                </button>
            </div>
        </x-slot>
    </x-modal-alert>

    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
        @csrf
    </form>

    @stack('scripts')
</body>

</html>