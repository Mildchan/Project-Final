@extends('home')

@section('css_before')
<style>
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
  }

  /* ===== ปุ่มแบบเดียวกับหน้า Restaurant ===== */
  .btn{
    border-radius:8px;
    font-weight:700;
    border:2px solid transparent;
    transition: all .18s ease;
    display:inline-flex; align-items:center; justify-content:center;
    padding:.5rem .9rem;
    line-height:1.25; font-size:14px;
  }

  /* ปุ่มแดงโปร่งใส ขอบแดง → hover แดงเข้มตัวอักษรขาว */
  .btn-primary,
  .btn-ghost{
    background: transparent;
    border-color: var(--red);
    color: var(--red);
  }
  .btn-primary:hover,
  .btn-primary:focus,
  .btn-ghost:hover,
  .btn-ghost:focus{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
    box-shadow: 0 0 0 .12rem rgba(211,47,47,.15);
  }

  /* โฟกัสช่องกรอก ให้เข้าธีมเดียวกัน */
  .form-control:focus{
    border-color: var(--red);
    box-shadow: 0 0 0 .15rem rgba(211,47,47,.25);
  }
</style>
@endsection

@section('content')
<div class="container mt-4">
  <div class="row"><div class="col-sm-9">
    <h3 class="mb-3"> :: Update Member :: </h3>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <form action="/member/{{ $member_id }}" method="post" novalidate>
          @csrf @method('put')

          {{-- Member Name --}}
          <div class="form-group row mb-3">
            <label class="col-sm-3 col-form-label" for="member_name"> Name </label>
            <div class="col-sm-8">
              <input id="member_name" type="text" class="form-control"
                     name="member_name" required minlength="3" maxlength="200"
                     value="{{ old('member_name', $member_name) }}">
              @error('member_name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Email --}}
          <div class="form-group row mb-3">
            <label class="col-sm-3 col-form-label" for="member_username"> Email </label>
            <div class="col-sm-8">
              <input id="member_username" type="email" class="form-control"
                     name="member_username" required maxlength="200"
                     value="{{ old('member_username', $member_username) }}">
              @error('member_username') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Actions --}}
          <div class="form-group row">
            <label class="col-sm-3"></label>
            <div class="col-sm-8">
              <button type="submit" class="btn btn-primary me-2">Update</button>
              <a href="/member" class="btn btn-ghost">Cancel</a>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div></div>
</div>
@endsection

