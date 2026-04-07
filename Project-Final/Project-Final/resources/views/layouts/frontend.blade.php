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
      :root{
        --red:#d32f2f; --red-dark:#9a0007;
        --yellow:#facc15; --yellow-dark:#eab308;
        --ink:#1a1a1a; --line:#e9e9e9; --search-h:46px;
      }
      body{
        background: linear-gradient(135deg,#fff5f5,#ffe4e4,#fff) fixed;
        background-size: 400% 400%;
        animation: bgMove 15s ease infinite;
        font-family: 'Segoe UI', sans-serif; color: var(--ink);
      }
      @keyframes bgMove{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}

      .navbar{
        position: sticky;         
        top: 0;                    
        z-index: 1050;             
        backdrop-filter: blur(10px) saturate(120%);
        background:rgba(211,47,47,.88)!important;
        box-shadow:0 8px 24px rgba(0,0,0,.12);
      }
      .navbar-brand{font-weight:900; font-size:clamp(1.1rem,2vw,1.35rem); color:#fff!important; text-shadow:0 1px 3px rgba(0,0,0,.18);}
      .nav-link{color:#fff!important; font-weight:600; position:relative; padding:.35rem .7rem!important;}
      .nav-link:hover{background:rgba(255,255,255,.12); border-radius:.6rem;}
      .nav-link::after{content:""; position:absolute; left:.7rem; right:.7rem; bottom:-6px; height:2px; background:#fff; transform:scaleX(0); transition:.22s;}
      .nav-link:hover::after,.nav-link.active::after{transform:scaleX(1);}
      .navbar-toggler{padding:.12rem .36rem; border:1px solid rgba(255,255,255,.65); border-radius:.55rem;}
      .navbar-toggler:focus{box-shadow:none;}
      .navbar-toggler .navbar-toggler-icon{width:1rem; height:1rem;}

      /* Search */
      .search-form{max-width:520px; flex:1;}
      .search-shell{border:1px solid #e0e0e0; border-radius:999px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,.08); background:#fff; height:var(--search-h); display:flex; align-items:center; width:100%;}
      .search-shell .input-group-text{background:#fff; border:0; padding-inline:.8rem; height:100%; display:flex; align-items:center;}
      .search-shell .form-control{border:0; box-shadow:none; height:100%; padding-inline:.85rem;}

      /* Title + Filter */
      .title-bar{background:linear-gradient(90deg,var(--red),var(--red-dark)); color:#fff; border:0; border-radius:16px;
        padding:clamp(.75rem,2vw,1rem) clamp(.9rem,2vw,1.2rem); box-shadow:0 6px 16px rgba(211,47,47,.4);
        font-weight:800; display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap;}
      .btn-filter{background:#fff; color:var(--red-dark); font-weight:800; border:0; border-radius:999px; box-shadow:0 3px 10px rgba(0,0,0,.12); padding:.42rem .9rem;}
      .dropdown-menu.filter-menu{border-radius:12px; border:1px solid #eee; box-shadow:0 10px 24px rgba(0,0,0,.12);}
      .filter-item{font-weight:700;}
      .filter-item.active{background:rgba(211,47,47,.1);}

      /* Content / Cards */
      .page-wrap{padding:20px 0;}
      .content-box{background:rgba(255,255,255,.85); border-radius:20px; padding:clamp(16px,2.2vw,24px); box-shadow:0 10px 30px rgba(0,0,0,.12); backdrop-filter:blur(6px);}
      .home-scope .card{border:0; border-radius:16px; background:linear-gradient(135deg,#fff,#fff7f7); box-shadow:0 8px 18px rgba(0,0,0,.08); transition:transform .25s, box-shadow .25s;}
      .home-scope .card:hover{transform:translateY(-6px) scale(1.02); box-shadow:0 12px 28px rgba(211,47,47,.25);}
      .home-scope .card-title{font-weight:800; color:var(--red-dark); font-size:clamp(1rem,2.4vw,1.25rem);}
      .card-img-top{aspect-ratio:16/9; object-fit:cover; width:100%;}

      /* Equal height cards – เฉพาะหน้าแรก */
      .home-scope .equal-cards > *{display:flex;}
      .home-scope .equal-cards .card{display:flex; flex-direction:column; width:100%;}
      .home-scope .equal-cards .card-body{flex:1 1 auto; display:flex; flex-direction:column;}
      .home-scope .equal-cards .card-footer{margin-top:auto;}

      /* Footer */
      footer{margin-top:2rem; background:linear-gradient(90deg,var(--red),var(--red-dark)); color:#fff;}
      .footer-inner{padding:clamp(1rem,2.2vw,1.5rem) 0; text-align:center;}
      .footer-inner p{margin:0; opacity:.95; font-weight:600; letter-spacing:.2px;}

      /* Header image */
      .header-bar{border-radius:0; overflow:hidden; line-height:0; margin:0; padding:0;}
      .header-bar img{width:100%; height:auto; display:block;}

      @media (max-width:992px){ .search-form{max-width:420px;} :root{--search-h:42px;} }
      @media (max-width:768px){ .search-form{max-width:100%;} :root{--search-h:40px;} }
      @media (max-width:576px){ :root{--search-h:38px;} .navbar{padding-top:.5rem; padding-bottom:.5rem;} }
    </style>
  </head>
  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container align-items-center">
        <a class="navbar-brand" href="/">HiwShabu</a>

        <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
          <form action="/search" method="get" class="d-none d-md-flex search-form" role="search">
            <div class="input-group search-shell w-100">
              <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
              <input class="form-control" type="text" name="keyword" placeholder="ค้นหาชื่อร้าน / เมนู" aria-label="Search" required value="{{ $keyword ?? ''}}">
            </div>
          </form>

          <a class="btn btn-outline-light d-inline-flex align-items-center" href="/login">
            <i class="bi bi-person-circle me-1"></i> Login
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>

        <div class="collapse navbar-collapse justify-content-lg-end mt-2 mt-lg-0" id="nav">
          <ul class="navbar-nav me-lg-0">
            <li class="nav-item"><a class="nav-link {{ request()->is('/')?'active':'' }}" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('reviews.index')?'active':'' }}" href="{{ route('reviews.index') }}">Reviews</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('favorites.index')?'active':'' }}" href="{{ route('favorites.index') }}">Favorites</a></li>
          </ul>

          <form action="/search" method="get" class="d-flex d-md-none w-100 mt-2" role="search">
            <div class="input-group search-shell w-100">
              <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
              <input class="form-control" type="text" name="keyword" placeholder="ค้นหาชื่อร้าน / เมนู" aria-label="Search" required value="{{ $keyword ?? ''}}">
            </div>
          </form>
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

    {{-- Header Image (เฉพาะหน้า Home) --}}
    @if(request()->is('/'))
      <div class="container p-0">
        <div class="header-bar">
          <img src="{{ asset('images/Hiwchanshabu.png') }}" alt="HiwShabu Header">
        </div>
      </div>
    @endif

    <!-- Title bar + Filter -->
    <div class="container mt-3">
      <div class="title-bar">
        @php
          $title = 'รวมร้านชาบู & หม่าล่า';
          if (request()->routeIs('reviews.index'))   $title = 'รีวิวของฉัน';
          if (request()->routeIs('favorites.index')) $title = 'ร้านโปรดของฉัน';
        @endphp
        <span>{{ $title }}</span>

        @if(request()->is('/'))
          @php
            $cat  = request('category');
            $sort = request('sort');
          @endphp
          <div class="d-flex ms-auto align-items-center gap-2">
            {{-- Filter --}}
            <div class="dropdown">
              <button class="btn btn-filter dropdown-toggle d-inline-flex align-items-center" type="button" id="filterMenu" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-list"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end filter-menu" aria-labelledby="filterMenu">
                <li><a class="dropdown-item filter-item {{ $cat==='' || is_null($cat) ? 'active' : '' }}" href="{{ url('/'.($sort ? '?sort='.$sort : '')) }}">ทั้งหมด</a></li>
                <li><a class="dropdown-item filter-item {{ $cat==='บุฟเฟต์' ? 'active' : '' }}" href="{{ url('/?category=บุฟเฟต์'.($sort ? '&sort='.$sort : '')) }}">บุฟเฟต์</a></li>
                <li><a class="dropdown-item filter-item {{ $cat==='ตามสั่ง' ? 'active' : '' }}" href="{{ url('/?category=ตามสั่ง'.($sort ? '&sort='.$sort : '')) }}">ตามสั่ง</a></li>
              </ul>
            </div>

            {{-- Sort --}}
            <div class="dropdown">
              <button class="btn btn-filter dropdown-toggle d-inline-flex align-items-center" type="button" id="sortMenu" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-arrow-down-up"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end filter-menu" aria-labelledby="sortMenu">
                <li><a class="dropdown-item filter-item {{ $sort==='asc' ? 'active' : '' }}" href="{{ url('/?sort=asc'.($cat ? '&category='.$cat : '')) }}">ราคาน้อย → มาก</a></li>
                <li><a class="dropdown-item filter-item {{ $sort==='desc' ? 'active' : '' }}" href="{{ url('/?sort=desc'.($cat ? '&category='.$cat : '')) }}">ราคามาก → น้อย</a></li>
              </ul>
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Content -->
    <div class="container page-wrap">
      <div class="content-box home-scope">
        @if(request()->is('/'))
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 equal-cards">
            @yield('showProduct')
          </div>
        @else
          <div class="row g-3">
            @yield('showProduct')
          </div>
        @endif
      </div>
    </div>

    <!-- Footer -->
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

