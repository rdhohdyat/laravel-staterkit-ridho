<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title') Auth NexaDash</title>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/_shared.css') }}" />
  <style>
    html,
    body {
      height: 100%;
    }

    .auth-layout {
      min-height: 100vh;
      display: flex;
      background: var(--bg);
    }

    .auth-brand {
      width: 440px;
      flex-shrink: 0;
      background: linear-gradient(150deg, #064e3b 0%, var(--brand) 50%, var(--brand-mid) 100%);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 44px 48px;
      position: relative;
      overflow: hidden;
    }

    .auth-brand::before {
      content: '';
      position: absolute;
      width: 360px;
      height: 360px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.06);
      top: -80px;
      right: -80px;
    }

    .auth-brand::after {
      content: '';
      position: absolute;
      width: 240px;
      height: 240px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.05);
      bottom: 40px;
      left: -60px;
    }

    .auth-brand-blob {
      position: absolute;
      width: 180px;
      height: 180px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.04);
      bottom: 180px;
      right: -40px;
    }

    .auth-form-wrap {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 32px;
      overflow-y: auto;
    }

    .auth-form-box {
      width: 100%;
      max-width: 440px;
    }

    .auth-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 20px 0;
      color: var(--muted-light);
      font-size: 12px;
    }

    .auth-divider::before,
    .auth-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      padding: 11px 18px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      border: 1.5px solid var(--border);
      background: white;
      color: var(--text);
      font-family: 'Fira Sans', sans-serif;
    }

    .social-btn:hover {
      border-color: #a7f3d0;
      background: var(--brand-light);
    }

    .strength-bar {
      height: 3px;
      border-radius: 999px;
      transition: all 0.3s;
    }

    @media (max-width: 768px) {
      .auth-brand {
        display: none;
      }
    }

    @keyframes spin {
      to {
        transform: rotate(360deg)
      }
    }
  </style>
  @stack('styles')
</head>

<body>
  <div class="auth-layout" x-data="{ showPass: false, showPass2: false, loading: false, password: '' }">

    <div class="auth-brand">
      <div class="auth-brand-blob"></div>
      <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:1;">
        <div
          style="width:42px;height:42px;background:rgba(255,255,255,0.18);border-radius:12px;display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.25);">
          <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2.2"
              stroke-linejoin="round" />
          </svg>
        </div>
        <div>
          <div style="font-size:18px;font-weight:800;color:white;letter-spacing:-0.03em;">NexaDash</div>
          <div style="font-size:11px;color:rgba(255,255,255,0.6);">Starter Kit v2.0</div>
        </div>
      </div>

      @yield('brand_content')

      <div style="position:relative;z-index:1;font-size:12px;color:rgba(255,255,255,0.45);">Â© 2025 NexaDash. All rights
        reserved.</div>
    </div>

    <div class="auth-form-wrap anim">
      <div class="auth-form-box">
        @yield('content')
      </div>
    </div>
  </div>

  @stack('scripts')
</body>

</html>