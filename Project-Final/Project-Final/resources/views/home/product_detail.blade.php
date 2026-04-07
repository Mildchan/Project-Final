@extends('frontend')

@section('css_before')
<style>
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

  .btn-map{
    font-size:.9rem;     
    padding:.45rem 1.25rem; 
    border:none !important;
    border-radius:10px;
    font-weight:700;
    text-decoration:none !important;
    min-width:150px;      
    text-align:center;
    background:#facc15;
    color:#111;
    display:inline-block;
  }
  .btn-map:hover{ background:#eab308; color:#111; }

  .phone-link{
    color:#9a0007; font-weight:600; text-decoration:none;
  }
  .phone-link:hover{ color:#d32f2f; }
</style>
@endsection

@section('navbar')
@endsection

@section('showProduct')

<div class="col-12 col-sm-3 col-md-3 mb-2">
    <div class="card w-100">
        @if(!empty($restaurant->restaurant_img))
            <img src="{{ asset('storage/' . $restaurant->restaurant_img) }}" 
                 class="card-img-top"
                 alt="{{ $restaurant->restaurant_name }}">
        @else
            <div class="card-body text-muted">No image</div>
        @endif
    </div>
</div>

<div class="col-12 col-sm-8 col-md-8 mb-2">
    <h5 class="card-title mb-2">
        {{ $restaurant->restaurant_name }}
        @if(!empty($restaurant->category))
            @php $cat = trim($restaurant->category); @endphp
            @if($cat === 'บุฟเฟ่ต์' || $cat === 'บุฟเฟต' || $cat === 'บุฟเฟ')
                <span class="badge-chip badge-buffet">{{ $restaurant->category }}</span>
            @elseif($cat === 'ตามสั่ง' || $cat === 'อาหารตามสั่ง')
                <span class="badge-chip badge-ordermade">{{ $restaurant->category }}</span>
            @else
                <span class="badge-chip badge-other">{{ $restaurant->category }}</span>
            @endif
        @endif
    </h5>

    <p class="mb-2">
        <b>ราคาเริ่มต้น:</b> {{ number_format($restaurant->restaurant_price, 2) }} บาท
    </p>

    <p class="mb-3">
        <b>รายละเอียดร้าน</b><br>
        {{ $restaurant->restaurant_detail }}
    </p>

    @if(!empty($restaurant->phone))
        <p class="mb-2">
            <b>โทร:</b>
            <a href="tel:{{ preg_replace('/\s+/', '', $restaurant->phone) }}" class="phone-link">
                {{ $restaurant->phone }}
            </a>
        </p>
    @endif

    @if(!empty($restaurant->map_location))
        <div class="mt-3">
            <a class="btn-map" href="{{ $restaurant->map_location }}" target="_blank" rel="noopener">
                เปิดแผนที่
            </a>
        </div>
    @endif

    @if(!empty($restaurant->detailCreate))
        <p class="text-secondary mt-3 mb-0">
            วันที่เผยแพร่ {{ \Carbon\Carbon::parse($restaurant->detailCreate)->format('d/m/Y') }}
        </p>
    @endif
</div>

@endsection

@section('footer')
@endsection

@section('js_before')
@endsection
