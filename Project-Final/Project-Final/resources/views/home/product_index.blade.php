{{-- resources/views/products/product_index.blade.php --}}
@extends('frontend')

@section('css_before')
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    .restaurant-name{
      color:#d32f2f !important;
      font-weight:800;
      text-decoration:none !important;
    }
    .restaurant-name:hover{ text-decoration:underline; }

    .badge-chip{
      display:inline-block;
      padding:.32rem .65rem;
      border-radius:999px;
      font-weight:800;
      font-size:.82rem;
      line-height:1;
      margin-left:.4rem;
    }
    .badge-buffet{ background:#d32f2f; color:#111; }
    .badge-ordermade{ background:#fff9c4; color:#111; border:1px solid #eab308; }
    .badge-other{ background:#ffe5e5; color:#9a0007; border:1px solid #f3b4b4; }

    .btn-map, .btn-detail{
      font-size:.75rem;
      padding:.2rem .55rem;
      border:none !important;
      border-radius:8px;
      font-weight:700;
      text-decoration:none !important;
      min-width:100px;
      text-align:center;
    }
    .btn-map{ background:#facc15; color:#111; }
    .btn-map:hover{ background:#eab308; color:#111; }
    .btn-detail{ background:#d32f2f; color:#fff; }
    .btn-detail:hover{ background:#9a0007; color:#fff; }

    .phone-link{ color:#9a0007; font-weight:600; text-decoration:none; }
    .phone-link:hover{ color:#d32f2f; }

    .card-actions{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:.5rem;
      margin-top:.35rem;
    }

    .card-img-top{
      width:100%;
      aspect-ratio:16/9;
      object-fit:cover;
      display:block;
    }

    .card.h-100{ display:flex; flex-direction:column; }
    .card-body.flex-fill{ flex:1 1 auto; display:flex; flex-direction:column; }
    .card-footer.mt-auto{ margin-top:auto; background:transparent; border:0; padding-top:0.25rem; }
  </style>
@endsection

@section('navbar')
@endsection

@section('showProduct')

  @if(session('ok'))
    <div id="fav-flash" class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @foreach($restaurants as $data)
    <div class="col-12 col-sm-6 col-lg-4 mb-2">
      <div class="card h-100 w-100">
        <a href="{{ url('/detail/' . $data->id) }}">
          @if(!empty($data->restaurant_img))
            <img src="{{ asset('storage/' . $data->restaurant_img) }}"
                 class="card-img-top"
                 alt="{{ $data->restaurant_name }}">
          @else
            <div class="card-body text-muted">No image</div>
          @endif
        </a>

        <div class="card-body flex-fill">
          <h5 class="card-title mb-1 d-flex justify-content-between align-items-start">
            <span>
              <a href="{{ url('/detail/' . $data->id) }}" class="restaurant-name">
                {{ $data->restaurant_name }}
              </a>

              @if(!empty($data->category))
                @php $cat = trim($data->category); @endphp
                @if($cat === 'บุฟเฟ่ต์' || $cat === 'บุฟเฟต' || $cat === 'บุฟเฟ')
                  <span class="badge-chip badge-buffet">{{ $data->category }}</span>
                @elseif($cat === 'ตามสั่ง' || $cat === 'อาหารตามสั่ง')
                  <span class="badge-chip badge-ordermade">{{ $data->category }}</span>
                @else
                  <span class="badge-chip badge-other">{{ $data->category }}</span>
                @endif
              @endif
            </span>

            @php
              $isFav = in_array($data->id, $favoriteIds ?? []);
            @endphp
            <form action="{{ route('favorites.toggle', $data->id) }}" method="post" class="ms-2">
              @csrf
              <button type="submit"
                class="btn btn-sm {{ $isFav ? 'btn-danger' : 'btn-outline-danger' }}"
                title="{{ $isFav ? 'เอาออกจากโปรด' : 'เพิ่มเป็นโปรด' }}">
                <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
              </button>
            </form>
          </h5>

          <p class="card-text mb-2">
            ราคาเริ่มต้น {{ number_format((float) $data->restaurant_price, 2) }} บาท
          </p>

          @if(!empty($data->phone))
            <p class="mb-1">
              <b>โทร:</b>
              <a href="tel:{{ preg_replace('/\s+/', '', $data->phone) }}" class="phone-link">
                {{ $data->phone }}
              </a>
            </p>
          @endif

          <div class="card-actions">
            <div>
              @if(!empty($data->map_location))
                <a href="{{ $data->map_location }}" target="_blank" rel="noopener" class="btn-map">แผนที่</a>
              @endif
            </div>
            <div>
              <a href="{{ url('/detail/' . $data->id) }}" class="btn-detail">เพิ่มเติม</a>
            </div>
          </div>
        </div>

        <div class="card-footer mt-auto"></div>
      </div>
    </div>
  @endforeach

  <div class="row mt-2 mb-2">
    <div class="col-sm-5 col-md-5"></div>
    <div class="col-sm-3 col-md-3">
      <center>
        {{ $restaurants->links() }}
      </center>
    </div>
  </div>

@endsection

@section('footer')
@endsection

@section('js_before')
  <script>
    (function () {
      const el = document.getElementById('fav-flash');
      if (!el) return;
      setTimeout(() => {
        el.classList.add('fade');
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 600);
      }, 1500);
    })();
  </script>
@endsection

