<div class="card mb-3 border-0">
  <div class="card-body">
    <h5 class="mb-3">เขียนรีวิว</h5>

    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <form method="post" action="{{ route('reviews.store.global') }}" novalidate>
      @csrf

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">เลือกร้าน</label>
          <select name="restaurant_id"
                  class="form-control @error('restaurant_id') is-invalid @enderror"
                  required>
            <option value="">-- เลือกร้าน --</option>
            @foreach(($restaurants ?? []) as $r)
              <option value="{{ $r->id }}"
                {{ old('restaurant_id')==$r->id ? 'selected' : '' }}>
                {{ $r->restaurant_name ?? ('#'.$r->id) }}
              </option>
            @endforeach
          </select>
          @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Email (username)</label>
          <input type="email"
                 name="member_username"
                 class="form-control @error('member_username') is-invalid @enderror"
                 value="{{ old('member_username') }}"
                 placeholder="name@example.com"
                 autocomplete="email"
                 required>
          @error('member_username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">ชื่อที่แสดง</label>
          <input type="text"
                 name="member_name"
                 class="form-control @error('member_name') is-invalid @enderror"
                 value="{{ old('member_name') }}"
                 placeholder="เช่น คุณชาบู"
                 minlength="2"
                 required>
          @error('member_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
        <div class="col-md-10">
          <label class="form-label">ความคิดเห็น</label>
          <textarea name="review_comment"
                    class="form-control @error('review_comment') is-invalid @enderror"
                    rows="2"
                    minlength="5"
                    placeholder="เล่าประสบการณ์ ความประทับใจ รสชาติ บริการ ฯลฯ"
                    required>{{ old('review_comment') }}</textarea>
          @error('review_comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="form-text">คำแนะนำ: เขียนอย่างน้อย 5 ตัวอักษร</div>
        </div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">ส่งรีวิว</button>
        <a href="{{ url()->previous() }}" class="btn btn-danger">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>
