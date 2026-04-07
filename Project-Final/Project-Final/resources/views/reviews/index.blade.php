{{-- resources/views/reviews/index.blade.php --}}
@extends('frontend')

@section('page_title', 'Reviews')

@section('css_before')
<style>
  /* ===== Red Minimal theme (same as backoffice tables/buttons) ===== */
  :root{ --red:#d32f2f; --red-dark:#9a0007; }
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

  .btn-danger{
    background: transparent;
    border:2px solid var(--red-dark);
    color:var(--red-dark);
    font-weight:700;
    border-radius:8px;
    transition:.18s;
  }
  .btn-danger:hover{ background:var(--red-dark); color:#fff; }

  .btn-outline-secondary{ border-radius:8px; }

  .form-control:focus{
    border-color: var(--red); box-shadow: none;
  }

  .pagination .page-link{
    color:var(--red); border:1px solid var(--red); border-radius:6px; margin:0 3px; transition:.18s;
  }
  .pagination .page-link:hover{ background:var(--red-dark); color:#fff; border-color:var(--red-dark); }
  .pagination .active .page-link{ background:var(--red); color:#fff; border-color:var(--red); }

  .card{ border:1px solid #eee; border-radius:14px; }

  .restaurant-link{
    color: var(--red);
    text-decoration: none;
    font-weight: 600;
  }
  .restaurant-link:hover{
    color: var(--red-dark);
  }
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

  {{-- ยังไม่ลงทะเบียน -> ฟอร์มลงทะเบียน --}}
  @if(!session()->has('front_member_id'))
    <div class="col-12">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="mb-3">ลงทะเบียนสมาชิก / เข้าสู่ระบบ</h5>

          <form method="post" action="{{ route('front.register') }}" novalidate>
            @csrf
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">อีเมล (แนะนำ Gmail)</label>
                <input type="email"
                       name="member_username"
                       class="form-control @error('member_username') is-invalid @enderror"
                       placeholder="name@gmail.com"
                       value="{{ old('member_username') }}"
                       required>
                @error('member_username') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">ชื่อที่แสดง</label>
                <input type="text"
                       name="member_name"
                       class="form-control @error('member_name') is-invalid @enderror"
                       minlength="2" maxlength="200"
                       value="{{ old('member_name') }}"
                       required>
                @error('member_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mt-2">
              <button class="btn btn-primary">เสร็จสิ้น</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @else
    <div class="col-12">
      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">
              ส่งรีวิวในนาม: {{ session('front_name') }}
              <span class="text-muted">({{ session('front_email') }})</span>
            </h5>
            <form method="post" action="{{ route('front.logout') }}">
              @csrf
              <button class="btn btn-outline-secondary btn-sm">ออกจากระบบ</button>
            </form>
          </div>

          <form method="post" action="{{ route('front.reviews.store') }}" novalidate>
            @csrf
            <div class="row g-2">
              <div class="col-md-4">
                <label class="form-label">เลือกร้าน</label>
                <select name="restaurant_id"
                        class="form-control @error('restaurant_id') is-invalid @enderror"
                        required>
                  <option value="">-- เลือกร้าน --</option>
                  @foreach(($restaurantOptions ?? []) as $opt)
                    <option value="{{ $opt->id }}" {{ old('restaurant_id')==$opt->id ? 'selected':'' }}>
                      {{ $opt->restaurant_name }}
                    </option>
                  @endforeach
                </select>
                @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-2">
                <label class="form-label">ให้คะแนน</label>
                <select name="review_rating"
                        class="form-control @error('review_rating') is-invalid @enderror"
                        required>
                  <option value="">--</option>
                  @for($i=1;$i<=5;$i++)
                    <option value="{{ $i }}" {{ old('review_rating')==$i ? 'selected':'' }}>{{ $i }}</option>
                  @endfor
                </select>
                @error('review_rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">ความคิดเห็น</label>
                <textarea name="review_comment"
                          class="form-control @error('review_comment') is-invalid @enderror"
                          rows="2" minlength="5" required>{{ old('review_comment') }}</textarea>
                @error('review_comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mt-2 d-flex gap-2">
              <button class="btn btn-primary">ส่งรีวิว</button>
              <a href="{{ url()->previous() }}" class="btn btn-danger">ยกเลิก</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- ฟีดรีวิว --}}
  <div class="col-12 mt-3">
    <h5 class="mb-3">รีวิวล่าสุด</h5>

    @forelse($reviews as $rev)
      <div class="card mb-2">
        <div class="card-body">
          <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
              <b>{{ $rev->member->member_name ?? 'ผู้ใช้' }}</b>
              <span class="text-muted">({{ $rev->member->member_username ?? '-' }})</span>
              <span class="ms-2">ให้คะแนน
                <span class="badge text-bg-warning">{{ $rev->review_rating }}/5★</span>
              </span>
            </div>
            <div class="text-muted">
              @if(!empty($rev->dateCreate))
                {{ \Carbon\Carbon::parse($rev->dateCreate)->format('d/m/Y H:i') }}
              @endif
            </div>
          </div>

          <div class="mt-1">
            ร้าน:
            @if($rev->restaurant)
              <a href="{{ url('/detail/'.$rev->restaurant->id) }}" 
                 class="restaurant-link" target="_blank">
                {{ $rev->restaurant->restaurant_name }}
              </a>
            @else
              <span class="text-muted">#{{ $rev->id }}</span>
            @endif
          </div>

          <div class="mt-2">{{ $rev->review_comment }}</div>

          @if(session()->has('front_member_id') && session('front_member_id') == ($rev->member_id ?? 0))
            <div class="mt-2 d-flex gap-2">
              <span class="badge text-bg-secondary align-self-center">รีวิวของฉัน</span>
              <form method="POST"
                    action="{{ route('reviews.remove', $rev->review_id) }}"
                    onsubmit="return confirm('ลบรีวิวนี้หรือไม่?');"
                    class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">ลบรีวิว</button>
              </form>
            </div>
          @endif
        </div>
      </div>
    @empty
      <div class="text-muted">— ยังไม่มีรีวิว —</div>
    @endforelse

    <div class="d-flex justify-content-center my-2">
      {{ $reviews->links() }}
    </div>
  </div>
@endsection
