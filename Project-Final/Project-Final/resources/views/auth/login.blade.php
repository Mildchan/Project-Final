@extends('frontendAuth')

@section('css_before')
<style>
  /* สีมาตรฐาน (ใช้แค่ในหน้านี้ กรณี layout ยังไม่มีตัวแปรสี) */
  :root{ --red:#d32f2f; --red-dark:#9a0007; }

  /* ปุ่ม cancel พื้นหลังใส ขอบแดง */
  .btn-cancel{
    background: transparent !important;
    border: 2px solid var(--red) !important;
    color: var(--red) !important;
    font-weight: 700;
    border-radius: 12px;
    padding: .45rem 1rem;
    transition: .18s;
    box-shadow: none !important; /* ไม่เด้ง/ไม่มีเงา */
  }
  .btn-cancel:hover{
    background: var(--red-dark) !important;
    border-color: var(--red-dark) !important;
    color: #fff !important;
  }
</style>
@endsection

@section('navbar')
@endsection

@section('showProduct')

<div class="container mt-4">
  <div class="row">
    <div class="col-sm-4"></div>
    <div class="col-sm-6">

      <h3>Login </h3>

      <form action="/login" method="post" autocomplete="off">
        @csrf

        <div class="form-group row mb-2">
          <div class="col-sm-7">
            <input type="text"
                   class="form-control"
                   name="user_username"
                   required
                   placeholder="email/username"
                   minlength="3"
                   value="{{ old('user_username') }}"
                   autocomplete="username" autofocus>
            @error('user_username')
              <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-2">
          <div class="col-sm-7">
            <input type="password"
                   class="form-control"
                   name="user_password"
                   required
                   placeholder="Password"
                   minlength="3"
                   autocomplete="current-password">
            @error('user_password')
              <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-2">
          <div class="col-sm-5 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="/" class="btn btn-cancel">cancel</a>
          </div>
        </div>

      </form>

    </div>
  </div>
</div>

@endsection

@section('footer')
@endsection

@section('js_before')
@endsection

{{-- devbanban.com --}}

