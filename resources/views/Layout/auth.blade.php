<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title') - Sistem Pemilihan RT</title>

  <!-- font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap (optional, useful) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons (optional, used by some buttons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Global auth layout styles (shared between LoginAdmin & LoginUser) -->
  <style>
    :root {
      --auth-bg-1: #e6f0ff;
      --auth-bg-2: #cce0ff;
      --card-shadow: 0 8px 24px rgba(10, 40, 80, 0.08);
      --primary: #ff7a00;
      --primary-dark: #ff7a00;
      --radius: 14px;
      --text: #222;
    }


    /* Reset box sizing to avoid layout shifts from global CSS */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html,
    body {
      height: 100%;
      margin: 0;
      font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      background: linear-gradient(90deg, var(--auth-bg-1), var(--auth-bg-2));
      color: var(--text);
    }

    /* Wrapper for centered auth content */
    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px;
    }

    /* Shared auth card (two-column) */
    .auth-card {
      width: 100%;
      max-width: 980px;
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--card-shadow);
      overflow: hidden;
      display: flex;
      gap: 0;
    }

    /* Left hero panel */
    .auth-left {
      flex: 1 1 0;
      min-width: 0;
      background: #3495EC;
      color: #fff;
      padding: 48px;
      display: flex;
      align-items: center;
      text-align: center;
    }

    .auth-left1 {
      flex: 1 1 0;
      min-width: 0;
      background: #3495EC;
      color: #fff;
      padding: 48px;
      display: flex;
      align-items: center;
      text-align: center;
    }

    .auth-left .hero {
      max-width: 360px;
    }

    .auth-left1 .hero {
      max-width: 360px;
    }

    .auth-left h2 {
      margin: 0 0 10px;
      font-size: 26px;
      line-height: 1.05;
      font-weight: 700;
      margin-top: 25px;
    }

    .auth-left1 h2 {
      margin: 0 0 10px;
      font-size: 26px;
      line-height: 1.05;
      font-weight: 700;
      margin-top: 25px;
    }


    .auth-left p {
      margin: 0;
      font-size: 14px;
      opacity: 0.95;
    }

    .auth-left1 p {
      margin: 0;
      font-size: 14px;
      opacity: 0.95;
    }

    /* Right form panel */
    .auth-right {
      flex: 1 1 0;
      min-width: 300px;
      padding: 40px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .auth-right h3 {
      margin: 0 0 6px;
      font-size: 20px;
      font-weight: 700;
    }

    .auth-right p.lead {
      margin: 0 0 18px;
      color: #666;
      font-size: 14px;
    }

    .form-group {
      margin-bottom: 14px;
    }

    .form-label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
      font-size: 13px;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #d0d7de;
      padding: 10px 12px;
      font-size: 14px;
    }

    .btn-auth {
      display: inline-block;
      width: 100%;
      padding: 11px;
      border-radius: 8px;
      background: var(--primary);
      color: #fff;

      border: none;
      font-size: 15px;
      cursor: pointer;
    }

    .btn-auth:hover {
      background: var(--primary-dark);
    }

    .alert-auth {
      background: #fff0f0;
      color: #9b1c1c;
      border: 1px solid #ffd6d6;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 12px;
    }

    .auth-back {
      margin-top: 14px;
    }

    /* responsive: stack columns on small screens */
    @media (max-width: 860px) {
      .auth-card {
        flex-direction: column;
        max-width: 420px;
      }

      .auth-left {
        padding: 28px;
        order: 0;
      }

      .auth-right {
        padding: 28px;
        order: 1;
        min-width: auto;
      }
    }

    /* utility to prevent external CSS from overriding heading sizes in this layout */
    .auth-card h2,
    .auth-card h3,
    .auth-card p {
      font-family: "Poppins", sans-serif;
    }
  </style>

  @stack('styles')
</head>

<body>
  <div class="auth-wrapper">
    <div class="auth-card">
      {{-- provide structure for views: left + right. Views can either
      supply both panels or only right panel; here we yield content.
      Child views should output their inner markup within the auth-card container. --}}
      @yield('content')
    </div>
  </div>

  <!-- Bootstrap JS bundle (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')
</body>


</html>