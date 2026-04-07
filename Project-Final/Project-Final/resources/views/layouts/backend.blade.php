<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Back Office | HiwShabu</title>

    <!-- Bootstrap core -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @yield('css_before')

    <style>
      :root{
        --brand:#d32f2f; --brand-600:#b71c1c;
        --ink:#1f2937; --line:#e9e9e9; --surface:#fff; --bg:#fafafa;
        --radius:14px; --shadow:0 4px 18px rgba(0,0,0,.06);
      }
      html,body{
        background:var(--bg); color:var(--ink);
        font-family:ui-sans-serif,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans";
      }
      a, .btn, .nav-link{ text-decoration:none !important; }

      .bo-header{
        background:var(--brand); color:#fff; border-radius:0;
        box-shadow:var(--shadow); padding:12px 16px;
        display:flex; align-items:center; justify-content:space-between;
        position: fixed; top:0; left:0; right:0; z-index:1030;
        gap:12px;
      }
      .header-space{ height:70px; } 
      .menu-btn{
        border:1px solid rgba(255,255,255,.35);
        background:rgba(255,255,255,.08);
        color:#fff; padding:6px 12px;
        border-radius:10px; font-weight:700;
        display:inline-flex; align-items:center; gap:8px;
      }
      .menu-btn:hover{ background:rgba(255,255,255,.16); }

      .bo-user-btn{
        border:1px solid rgba(255,255,255,.35);
        background:rgba(255,255,255,.12);
        color:#fff; padding:6px 14px;
        border-radius:50px; font-weight:700;
        display:flex; align-items:center; gap:6px;
      }
      .bo-user-btn:hover{ background:rgba(255,255,255,.18); }
      .bo-user-btn small{ color:#ffdcdc; font-weight:600; }

      .user-dropdown .dropdown-menu{
        border:1px solid var(--line);
        border-radius:12px;
        box-shadow:0 10px 24px rgba(0,0,0,.12);
        padding:8px;
        min-width: 200px;
      }
      .user-dropdown .dropdown-item{
        border-radius:10px; font-weight:700;
      }
      .user-dropdown .dropdown-item.logout-btn{ color:#b71c1c; }
      .user-dropdown .dropdown-item.logout-btn:hover{ background:#fff5f5; }

      .offcanvas-custom{ width: 260px; background:var(--surface); border-right:1px solid var(--line); }
      .offcanvas-header{ border-bottom:1px solid var(--line); }
      .menu-title{ font-weight:800; color:var(--brand); margin:0; }
      .menu-list a{ display:block; padding:.7rem .9rem; border-radius:10px; font-weight:700; color:var(--ink); }
      .menu-list a:hover{ background:#f8f8f8; }
      .menu-list a.active{ background:var(--brand); color:#fff; box-shadow:0 6px 20px rgba(211,47,47,.15); }

      .bo-content{
        background:var(--surface); border:1px solid var(--line);
        border-radius:var(--radius); padding:18px; box-shadow:var(--shadow);
      }

      footer{
        background:var(--brand); color:#fff; border-radius:var(--radius);
        margin-top:24px; box-shadow:var(--shadow);
      }
      footer p{ margin:0; padding:10px 0; font-weight:600; letter-spacing:.2px; }

      .flex-spacer{ flex:1 1 auto; }
    </style>
  </head>
  <body>

    <!-- Header -->
    <div class="bo-header">
      <button class="menu-btn" type="button"
              data-bs-toggle="offcanvas" data-bs-target="#sideMenu"
              aria-controls="sideMenu">
        <i class="bi bi-list"></i> Menu
      </button>

      <div class="flex-spacer"></div>

      <div class="dropdown user-dropdown">
        <button class="bo-user-btn dropdown-toggle" type="button" id="userMenu"
                data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i>
          {{ session('user_name') ?? 'Guest' }} <small>(Admin)</small>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
          <li>
            <form id="logout-form-header" action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item d-flex align-items-center gap-2 logout-btn">
                <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
    <div class="header-space"></div>

    @yield('header')

    <!-- Main -->
    <div class="container mt-3">
      <div class="row">
        <div class="col-12">
          <div class="bo-content">
            @yield('content')
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="container mt-4 mb-2">
      <p class="text-center">by Hiwshabu.com © 2025</p>
    </footer>

    @yield('footer')

    <!-- Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start offcanvas-custom" tabindex="-1" id="sideMenu" aria-labelledby="sideMenuLabel">
      <div class="offcanvas-header">
        <h5 class="menu-title" id="sideMenuLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <nav class="menu-list d-grid gap-2">
          {{-- Home ถูกลบแล้ว --}}
          <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
          <a href="/restaurant" class="{{ request()->is('restaurant*') ? 'active' : '' }}">Restaurant</a>
          <a href="/member" class="{{ request()->is('member*') ? 'active' : '' }}">Member</a>
          <a href="/user" class="{{ request()->is('user*') ? 'active' : '' }}">User</a>
          <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">Reviews</a>
          <a href="{{ route('admin.favorites.index') }}" class="{{ request()->routeIs('admin.favorites.*') ? 'active' : '' }}">Favorites</a>
        </nav>

        @yield('sidebarMenu')
      </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

    @yield('js_before')
    @include('sweetalert::alert')
  </body>
</html>
