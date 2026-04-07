{{-- resources/views/favorites/index.blade.php --}}
@extends('frontend')

@section('page_title', 'หน้าที่ผู้ใช้งานถูกใจ')

@section('css_before')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  /* ===== Red Minimal Theme (transparent buttons + hover dark) ===== */
  :root{ --red:#d32f2f; --red-dark:#9a0007; }
  .form-control:focus{ border-color:var(--red); box-shadow:none; }

  .btn-primary{
    background: transparent !important;
    border: 2px solid var(--red) !important;
    color: var(--red) !important;
    font-weight: 700;
    border-radius: 8px;
    transition: .18s;
    padding: .375rem .75rem;
    line-height: 1.5;
  }
  .btn-primary:hover{
    background: var(--red-dark) !important;
    border-color: var(--red-dark) !important;
    color: #fff !important;
  }
  .btn-primary:focus,
  .btn-primary:active,
  .btn-primary:focus-visible{
    background: transparent !important;
    border-color: var(--red) !important;
    color: var(--red) !important;
    box-shadow: none !important;
  }
  .btn-primary:disabled{
    background: transparent !important;
    color: var(--red) !important;
    opacity: .65;
  }

  .btn-outline-primary{
    border: 2px solid var(--red) !important;
    color: var(--red) !important;
    font-weight: 700;
    border-radius: 8px;
    transition: .18s;
  }
  .btn-outline-primary:hover{
    background: var(--red-dark) !important;
    border-color: var(--red-dark) !important;
    color: #fff !important;
  }

  .btn-outline-danger{
    border: 2px solid var(--red-dark) !important;
    color: var(--red-dark) !important;
    font-weight: 700;
    border-radius: 8px;
    transition: .18s;
  }
  .btn-outline-danger:hover{ background: var(--red-dark) !important; color:#fff !important; }

  .btn-outline-secondary{ border-radius:8px; }

  .card{ border:1px solid #eee; border-radius:14px; }
  .card-img-top{ height:200px; object-fit:cover; }
  @media (min-width: 992px){ .card-img-top{ height:220px; } }

  .ratio-16x9.bg-light{ border-bottom:1px solid #eee; }

  .pagination .page-link{
    color:var(--red); border:1px solid var(--red); border-radius:6px; margin:0 3px; transition:.18s;
  }
  .pagination .page-link:hover{ background:var(--red-dark); color:#fff; border-color:var(--red-dark); }
  .pagination .active .page-link{ background:var(--red); color:#fff; border-color:var(--red); }
</style>
@endsection

@section('showProduct')
  {{-- Flash --}}
  <div class="col-12">
    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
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
  </div>

  @if(!session()->has('front_member_id'))
    <div class="col-12">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="mb-3">ลงทะเบียนสมาชิกเพื่อบันทึกรายการถูกใจ</h5>
          <form method="post" action="{{ route('front.register') }}" novalidate>
            @csrf
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">อีเมล (แนะนำ Gmail)</label>
                <input type="email" name="member_username" class="form-control"
                       placeholder="name@gmail.com" value="{{ old('member_username') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">ชื่อที่แสดง</label>
                <input type="text" name="member_name" class="form-control"
                       required minlength="2" maxlength="200" value="{{ old('member_name') }}">
              </div>
            </div>
            <div class="mt-2 d-flex gap-2">
              <button class="btn btn-primary">ลงทะเบียน</button>
              <a href="{{ route('reviews.index') }}" class="btn btn-outline-secondary">ไปหน้า Reviews</a>
            </div>
          </form>
        </div>
      </div>
    </div>

  @else
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="mb-0">รายการที่ฉันถูกใจ</h4>
        <form method="post" action="{{ route('front.logout') }}">
          @csrf
          <button class="btn btn-outline-secondary btn-sm">ออกจากระบบ</button>
        </form>
      </div>
    </div>

    @php $hasList = isset($favorites) && $favorites->count() > 0; @endphp

    @if($hasList)
      @foreach($favorites as $r)
        <div class="col-12 col-md-6 col-lg-4 mb-3 d-flex">
          <div class="card h-100 w-100">
            @if(!empty($r->restaurant_img))
              <img src="{{ asset('storage/'.$r->restaurant_img) }}" class="card-img-top" alt="{{ $r->restaurant_name }}">
            @else
              <div class="ratio ratio-16x9 bg-light d-flex align-items-center justify-content-center text-muted">
                ไม่มีรูปภาพ
              </div>
            @endif

            <div class="card-body d-flex flex-column">
              <h5 class="card-title d-flex justify-content-between align-items-start gap-2">
                <span class="pe-2">{{ $r->restaurant_name }}</span>
                <form action="{{ route('favorites.toggle', $r->id) }}" method="post">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="เอาออกจากรายการถูกใจ">
                    <i class="bi bi-heartbreak"></i>
                  </button>
                </form>
              </h5>

              <div class="text-muted small mb-2">
                ราคา ~ {{ number_format($r->restaurant_price,2) }}
                @if(!empty($r->category)) | {{ $r->category }} @endif
              </div>

              <div class="small text-muted mb-3">
                เพิ่มเมื่อ:
                @if(!empty($r->favorited_at))
                  {{ \Carbon\Carbon::parse($r->favorited_at)->format('d/m/Y H:i') }}
                @endif
              </div>

              <div class="mt-auto d-flex gap-2">
                <a href="{{ url('/detail/'.$r->id) }}" class="btn btn-primary btn-sm">ดูรายละเอียด</a>
                @if(!empty($r->map_location))
                  <a href="{{ $r->map_location }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">แผนที่</a>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endforeach

      <div class="col-12 mt-3 d-flex justify-content-center">
        {{ $favorites->links() }}
      </div>
    @else
      <div class="col-12">
        <div class="alert alert-danger">ยังไม่มีรายการถูกใจ</div>
      </div>
    @endif
  @endif
@endsection
