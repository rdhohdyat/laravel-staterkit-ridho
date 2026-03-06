<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Dashboard — NexaDash')</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500;600;700;800&family=Fira+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/_shared.css') }}"/>
  @stack('styles')
</head>
<body>
<div class="layout" 
     x-data="{ 
        collapsed: localStorage.getItem('sidebar-collapsed') === 'true', 
        modal: false 
     }" 
     x-init="$watch('collapsed', value => localStorage.setItem('sidebar-collapsed', value))"
     @keydown.escape.window="modal = false">

  @include('partials.navigation')

    @yield('content')

  </div>
</div>

@stack('scripts')
</body>
</html>