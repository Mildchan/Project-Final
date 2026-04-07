@extends('home')

@section('css_before')
<style>
  /* ================= Clean Minimal (no red borders) ================= */
  :root{
    --red:#d32f2f; --red-700:#b71c1c;
    --yellow:#facc15; --yellow-600:#eab308;
    --red-soft:#fff1f1; --ink:#222; --muted:#666; --card:#ffffff; --line:#e6e6e6;
  }

  html,body{ background:var(--red-soft); color:var(--ink); }

  /* Navbar */
  .navbar{ background-color: var(--red) !important; border-bottom: 3px solid var(--red-700); }
  .navbar .navbar-brand,.navbar .nav-link{ color:#fff !important; font-weight:600; }
  .navbar .nav-link.active,.navbar .nav-link:hover{ background-color: var(--red-700) !important; border-radius: 8px; }

  /* Content Box */
  .page-wrap{ padding: 16px 0 24px; }
  .content-box{ background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 20px; margin: 0 auto; max-width: 1120px; }

  /* Stat Tiles (ไม่มีไอคอน) */
  .stat{
    position:relative; background:#fff; border:1px solid var(--line); border-radius:16px;
    padding:16px; box-shadow:0 6px 18px rgba(0,0,0,.06); transition:.18s;
  }
  .stat::before{
    content:""; position:absolute; inset:0 0 auto 0; height:6px; border-radius:16px 16px 0 0;
    background:linear-gradient(90deg, #d32f2f, #ff7043, #facc15);
  }
  .stat:hover{ transform: translateY(-3px); box-shadow:0 10px 26px rgba(0,0,0,.10); border-color:#eaeaea; }
  .stat .label{ color:#555; font-weight:700; font-size:.95rem; }
  .stat .value{ color:#111; font-weight:900; font-size:clamp(1.05rem, 2.4vw, 1.35rem); letter-spacing:.2px; }

  /* Chart card */
  .chart-card{ background:#fff; border:1px solid var(--line); border-radius:14px; padding:12px; box-shadow:0 6px 18px rgba(0,0,0,.06); }
  .section-title{ color:#000; font-weight:600; margin:0 0 8px 0; }
</style>
@endsection

@section('header')
@endsection

@section('sidebarMenu')
@endsection

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="page-wrap">
  <div class="container">
    <div class="content-box">

      <div class="row mb-3">
        <div class="col-12">
          <h4 class="section-title">Dashboard</h4>
        </div>
      </div>

      <!-- Summary tiles -->
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="stat">
            <div class="label">Reviews</div>
            <div class="value">{{ number_format($countReview, 0) }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat">
            <div class="label">Restaurants</div>
            <div class="value">{{ number_format($countRestaurant, 0) }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat">
            <div class="label">Users</div>
            <div class="value">{{ number_format($countUser, 0) }}</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat">
            <div class="label">Views</div>
            <div class="value">{{ number_format($countView, 0) }}</div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12">
          <h4 class="section-title">จำนวนเข้าชมเว็บไซต์ล่าสุด 12 เดือน</h4>
          <div class="chart-card">
            <canvas id="visitsChart" height="300"></canvas>
          </div>
        </div>
      </div>


    </div>
  </div>
</div>

<script>
  /* ---------- Utilities: Gradients & Base Options ---------- */
  function makeLinearGradient(ctx, stops, vertical=true){
    const g = vertical
      ? ctx.createLinearGradient(0, 0, 0, 300)
      : ctx.createLinearGradient(0, 0, 300, 0);
    stops.forEach(s => g.addColorStop(s.pos, s.color));
    return g;
  }
  const baseOptions = {
    responsive:true,
    layout:{ padding:{ left:6,right:6,top:6,bottom:6 } },
    plugins:{
      legend:{ display:false },
      tooltip:{
        backgroundColor:'#222', titleColor:'#fff', bodyColor:'#fff',
        padding:10, displayColors:false, borderColor:'rgba(255,255,255,0.15)', borderWidth:1
      }
    },
    scales:{
      x:{ grid:{ color:'rgba(0,0,0,0.05)' }, ticks:{ color:'#444', font:{ weight:'600' } } },
      y:{ grid:{ color:'rgba(0,0,0,0.06)' }, ticks:{ color:'#444', font:{ weight:'600' }, beginAtZero:true } }
    }
  };

  /* ---------- Data from controller ---------- */
  const labelsVisits = {!! json_encode($label ?? [], JSON_UNESCAPED_UNICODE) !!};
  const dataVisits   = {!! json_encode($data ?? [], JSON_UNESCAPED_UNICODE) !!};

  const labelsReviews = {!! json_encode($labelReviews ?? ($label ?? []), JSON_UNESCAPED_UNICODE) !!};
  const dataReviews   = {!! json_encode($dataReviews ?? [], JSON_UNESCAPED_UNICODE) !!};

  const labelsRestaurants = {!! json_encode($labelRestaurants ?? ($label ?? []), JSON_UNESCAPED_UNICODE) !!};
  const dataRestaurants   = {!! json_encode($dataRestaurants ?? [], JSON_UNESCAPED_UNICODE) !!};

  /* ---------- Chart #1: Area Line + Points (แดง -> ส้ม -> เหลือง) ---------- */
  (function(){
    const ctx = document.getElementById('visitsChart').getContext('2d');
    const area = makeLinearGradient(ctx, [
      {pos:0,   color:'rgba(211,47,47,0.35)'},  
      {pos:.6,  color:'rgba(255,112,67,0.22)'}, 
      {pos:1,   color:'rgba(250,204,21,0.08)'}  
    ], true);

    new Chart(ctx, {
      type:'line',
      data:{
        labels: labelsVisits,
        datasets:[{
          label:'Visits',
          data: dataVisits,
          borderColor:'#d32f2f',
          backgroundColor: area,
          borderWidth:3,
          fill:true,
          cubicInterpolationMode:'monotone',
          tension:0.35,
          pointRadius:4,
          pointHitRadius:10,
          pointHoverRadius:7,
          pointBackgroundColor:'#fff',
          pointBorderColor:'#d32f2f',
          pointBorderWidth:2
        }]
      },
      options: baseOptions
    });
  })();

  /* ---------- Chart #2: Bar Vertical (Yellow gradient multi-stop) ---------- */
  (function(){
    const ctx = document.getElementById('reviewsChart').getContext('2d');
    const barGrad = makeLinearGradient(ctx, [
      {pos:0,   color:'rgba(250,204,21,0.85)'}, 
      {pos:.5,  color:'rgba(250,204,21,0.45)'},
      {pos:1,   color:'rgba(250,204,21,0.12)'}
    ], true);

    new Chart(ctx, {
      type:'bar',
      data:{
        labels: labelsReviews,
        datasets:[{
          label:'Reviews',
          data: dataReviews,
          backgroundColor: barGrad,
          borderColor:'#eab308',
          borderWidth:2,
          borderRadius:10,
          maxBarThickness: 30
        }]
      },
      options:{ ...baseOptions }
    });
  })();

  /* ---------- Chart #3: Bar Horizontal (Red gradient left->right) ---------- */
  (function(){
    const canvas = document.getElementById('restaurantsChart');
    const ctx = canvas.getContext('2d');

    const rowGrad = makeLinearGradient(ctx, [
      {pos:0,   color:'rgba(183,28,28,0.85)'},  
      {pos:.55, color:'rgba(255,112,67,0.55)'}, 
      {pos:1,   color:'rgba(211,47,47,0.25)'}   
    ], false);

    new Chart(ctx, {
      type:'bar',
      data:{
        labels: labelsRestaurants,
        datasets:[{
          label:'New Restaurants',
          data: dataRestaurants,
          backgroundColor: rowGrad,
          borderColor:'#b71c1c',
          borderWidth:2,
          borderRadius:10,
          barThickness:'flex'
        }]
      },
      options:{
        ...baseOptions,
        indexAxis:'y', 
        scales:{
          x:{ ...baseOptions.scales.x, beginAtZero:true },
          y:{ ...baseOptions.scales.y }
        }
      }
    });
  })();
</script>
@endsection

@section('footer')
@endsection

@section('js_before')
@endsection


