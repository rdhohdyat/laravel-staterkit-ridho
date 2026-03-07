<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta http-equiv="refresh" content="0; url={{ url('dashboard') }}"/>
  <title>NexaDash â€” Redirecting...</title>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Fira Sans', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
    .box { text-align: center; }
    .logo { width: 48px; height: 48px; background: var(--brand); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 8px 24px rgba(5,150,105,0.3); }
    h1 { font-size: 20px; font-weight: 800; color: var(--text); margin-bottom: 6px; }
    p { font-size: 14px; color: #6b7280; margin-bottom: 20px; }
    a { display: inline-block; background: var(--brand); color: white; padding: 10px 24px; border-radius: 10px; font-weight: 600; text-decoration: none; font-size: 14px; }
    a:hover { background: var(--brand-hover); }
  </style>
</head>
<body>
  <div class="box">
    <div class="logo">
      <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="white" stroke-width="2.2" stroke-linejoin="round"/></svg>
    </div>
    <h1>NexaDash</h1>
    <p>Redirecting to Dashboard...</p>
    <a href="{{ url('dashboard') }}">Go to Dashboard â†’</a>
  </div>
</body>
</html>

