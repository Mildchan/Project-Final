{{-- resources/views/frontend.blade.php --}}
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('html_title','HiwShabu • Laravel 12 Basic CRUD')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @yield('css_before')

    <style>
      :root{ --red:#d32f2f; --red-dark:#9a0007; --ink:#1a1a1a; --line:#e9e9e9; }

      /* ===== Background ===== */
      body{
        background: linear-gradient(135deg, #fff5f5, #ffe4e4, #fff) fixed;
        background-size: 400% 400%;
        animation: bgMove 15s ease infinite;
        font-family: 'Segoe UI', sans-serif;
        color: var(--ink);
      }
      @keyframes bgMove { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }

      /* ===== NAVBAR ===== */
      .navbar{
        backdrop-filter: blur(10px) saturate(120%);
        background: rgba(211,47,47,.88) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
      }
      .navbar-brand{
        font-weight:900; font-size:1.35rem; color:#fff !important; letter-spacing:.4px;
        text-shadow: 0 1px 3px rgba(0,0,0,.18);
      }
      .nav-link{
        color:#fff !important; font-weight:600; position:relative; padding:.35rem .7rem !important;
      }
      .nav-link:hover{ color:#fff; background:rgba(255,255,255,.12); border-radius:.6rem; }
      .nav-link::after{
        content:""; position:absolute; left:.7rem; right:.7rem; bottom:-6px; height:2px;
        background:#fff; transform:scaleX(0); transition:.22s;
      }
      .nav-link:hover::after, .nav-link.active::after{ transform:scaleX(1); }

      .btn-primary{
        background:#d32f2f !important; border-color:#d32f2f !important; color:#fff !important;
      }
      .btn-primary:hover{ background:#9a0007 !important; border-color:#9a0007 !important; }

      /* ===== Content ===== */
      .page-wrap{ padding: 20px 0; }
      .content-box{
        background: rgba(255,255,255,0.85); border-radius:20px; padding:24px;
        box-shadow: 0 10px 30px rgba(0,0,0,.12); backdrop-filter: blur(6px);
      }
      .home-scope .card{
        border:0; border-radius:16px; background:linear-gradient(135deg,#fff,#fff7f7);
        box-shadow:0 8px 18px rgba(0,0,0,.08); transition: transform .25s, box-shadow .25s;
      }
      .home-scope .card:hover{ transform: translateY(-6px) scale(1.02); box-shadow:0 12px 28px rgba(211,47,47,.25); }
      .home-scope .card-title{ font-weight:800; color:#9a0007; }

      .header-bar{ border-radius:0; overflow:hidden; line-height:0; margin:0; padding:0; }
      .header-bar img{ width:100%; height:auto; display:block; }

      footer{ margin-top:2rem; background:linear-gradient(90deg,#d32f2f,#9a0007); color:#fff; }
      .footer-inner{ padding:1.25rem 0; text-align:center; }
      .footer-inner p{ margin:0; opacity:.95; font-weight:600; letter-spacing:.2px; }
    </style>
  </head>
  <body>
    <!-- NAVBAR: เหลือแค่โลโก้ + Home -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="/">HiwShabu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="nav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link {{ request()->is('/')?'active':'' }}" href="/">Home</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    @if(session('flash_message') || $errors->any())
      <div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index:1080;">
        @if(session('flash_message'))
          <div id="flashAlert" class="alert alert-{{ session('flash_type','success') }} alert-dismissible fade show shadow" role="alert">
            {{ session('flash_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
        @if($errors->any())
          <div id="errorAlert" class="alert alert-danger alert-dismissible fade show shadow mt-2" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
      </div>
      <script>
        setTimeout(function(){
          var a=document.getElementById('flashAlert'); if(a){bootstrap.Alert.getOrCreateInstance(a).close();}
          var b=document.getElementById('errorAlert'); if(b){bootstrap.Alert.getOrCreateInstance(b).close();}
        },3000);
      </script>
    @endif
    @if(request()->is('/'))
    <div class="container p-0">
      <div class="header-bar">
        <img src="{{ asset('images/Hiwchanshabu.png') }}" alt="HiwShabu Header">
      </div>
    </div>
    @endif

    <!-- Content -->
    <div class="container page-wrap">
      <div class="content-box home-scope">
        <div class="row g-3">
          @yield('showProduct')
        </div>
      </div>
    </div>

    <footer>
      <div class="container">
        <div class="footer-inner">
          <p>© 2025 HiwShabu.com</p>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>





