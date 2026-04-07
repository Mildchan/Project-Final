{{-- resources/views/restaurants/review_show.blade.php --}}
@extends('frontend')

@section('css_before')
<style>
  .btn-primary{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:8px;
    transition: all .2s ease;
  }
  .btn-primary:hover{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
  }

  .btn-success{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:8px;
    transition: all .2s ease;
  }
  .btn-success:hover{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
  }

  .card{
    border-radius: 14px;
    border: 1px solid #eee;
  }
  .card-body{
    font-size: 0.95rem;
  }
</style>
@endsection

@section('showProduct')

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

  <div class="col-12 col-lg-8">
    <div class="card mb-3">
      <div class="card-body d-flex gap-3">
        @if(!empty($restaurant->restaurant_img))
          <img src="{{ asset('storage/'.$restaurant->restaurant_img) }}" alt="{{ $restaurant->restaurant_name }}" style="width:150px;height:150px;object-fit:cover" class="rounded">
        @endif
        <div>
          <h4 class="mb-1">
            {{ $restaurant->restaurant_name }}
            @if(!empty($restaurant->category))
              <span class="badge bg-danger ms-1">{{ $restaurant->category }}</span>
            @endif
          </h4>
          <div class="text-muted mb-2">
            ราคาเริ่มต้น {{ number_format($restaurant->restaurant_price,2) }} บาท
          </div>
          <div class="mb-2">{{ $restaurant->restaurant_detail }}</div>

          <div class="d-flex align-items-center gap-3">
            <div>
              เฉลี่ย:
              <span class="badge bg-success">{{ $summary['avg'] ?? 0 }}/5★</span>
            </div>
            <div>
              ทั้งหมด:
              <span class="badge bg-secondary">{{ $summary['count'] ?? 0 }} รีวิว</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card mb-3">
      <div class="card-body">
        @if(!session()->has('review_member_id'))
          <h5 class="mb-2">อยากรีวิวร้านนี้?</h5>
          <p class="text-muted mb-3">กดปุ่มด้านล่างเพื่อกรอกอีเมล (แนะนำ Gmail) และชื่อที่จะแสดง แล้วเริ่มเขียนรีวิวได้เลย</p>
          <a class="btn btn-primary" href="{{ route('reviews.start', $restaurant->id) }}">
            เริ่มรีวิว (กรอกอีเมล + ชื่อ)
          </a>
        @else
          <h5 class="mb-3">
            รีวิวในนาม: {{ session('review_name') }}
            <small class="text-muted">({{ session('review_username') }})</small>
          </h5>

          <form method="post" action="{{ route('reviews.store', $restaurant->id) }}" novalidate>
            @csrf
            <div class="row g-2">
              <div class="col-sm-3">
                <label class="form-label">ให้คะแนน</label>
                <select name="review_rating" class="form-control" required>
                  <option value="">--</option>
                  @for($i=1;$i<=5;$i++)
                    <option value="{{ $i }}" {{ old('review_rating')==$i ? 'selected':'' }}>{{ $i }}</option>
                  @endfor
                </select>
              </div>
              <div class="col-sm-9">
                <label class="form-label">ความคิดเห็น</label>
                <textarea name="review_comment" class="form-control" rows="2" required minlength="5">{{ old('review_comment') }}</textarea>
              </div>
            </div>
            <div class="mt-2">
              <button class="btn btn-success">ส่งรีวิว</button>
            </div>
          </form>
        @endif
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <h5 class="mb-2">รีวิวล่าสุดของร้านนี้</h5>

    @forelse($reviews as $rev)
      <div class="card mb-2">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <b>{{ $rev->member->member_name ?? 'ผู้ใช้' }}</b>
              <span class="text-muted">({{ $rev->member->member_username ?? '-' }})</span>
              <span class="ms-2">ให้คะแนน <span class="badge bg-success">{{ $rev->review_rating }}/5★</span></span>
              @if(session('review_member_id') == ($rev->member_id ?? 0))
                <span class="badge bg-secondary ms-2">รีวิวของฉัน</span>
              @endif
            </div>
            <div class="text-muted">
              @if(!empty($rev->dateCreate))
                {{ \Carbon\Carbon::parse($rev->dateCreate)->format('d/m/Y H:i') }}
              @endif
            </div>
          </div>
          <div class="mt-2">{{ $rev->review_comment }}</div>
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
