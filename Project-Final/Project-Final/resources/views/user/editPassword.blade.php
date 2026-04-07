@extends('home')

@section('css_before')
<style>
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
    --line:#e6e6e6;
  }

  .btn-primary{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:10px;
    transition: all .18s ease;
  }
  .btn-primary:hover{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
  }

  .btn-danger{
    background: transparent;
    border: 2px solid var(--red-dark);
    color: var(--red-dark);
    font-weight:700;
    border-radius:10px;
    transition: all .18s ease;
  }
  .btn-danger:hover{
    background: var(--red-dark);
    color:#fff;
  }

  .btn-outline-secondary{
    background: transparent !important;
    border: 2px solid var(--red) !important;
    color: var(--red) !important;
    font-weight:700;
    border-radius:10px;
    transition: all .18s ease;
  }
  .btn-outline-secondary:hover{
    background: var(--red-dark) !important;
    border-color: var(--red-dark) !important;
    color:#fff !important;
  }

  .form-control{
    border:1px solid var(--line);
    border-radius:10px;
  }
  .form-control:focus{
    border-color: var(--red);
    box-shadow: 0 0 0 .15rem rgba(211,47,47,.25);
  }

  label.col-sm-2{ font-weight:700; color:#444; }
  .text-danger{ margin-top:6px; }
</style>
@endsection

@section('header')
@endsection

@section('sidebarMenu')
@endsection

@section('content')

<div class="container mt-4">
  <div class="row">
    <div class="col-sm-12">

      <h3 class="mb-3"> :: form Update Password :: </h3>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <form action="/user/reset/{{ $user_id }}" method="post" autocomplete="off">
            @csrf
            @method('put')

            <div class="form-group row mb-3">
              <label class="col-sm-2"> Name </label>
              <div class="col-sm-6">
                <input type="text" class="form-control" value="{{ $user_name }}" disabled>
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2"> Email/Username </label>
              <div class="col-sm-6">
                <input type="email" class="form-control" value="{{ $user_username }}" disabled>
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2"> New Password </label>
              <div class="col-sm-6">
                <div class="input-group">
                  <input id="password" type="password" class="form-control"
                         name="password" required minlength="3"
                         placeholder="New Password (min 3 chars)" autocomplete="new-password">
                  <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('password', this)">Show</button>
                </div>
                @error('password')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
                <div class="form-text">คำแนะนำ: ใช้ตัวอักษร ตัวเลข หรือสัญลักษณ์ผสมกันเพื่อความปลอดภัย</div>
              </div>
            </div>

            <div class="form-group row mb-4">
              <label class="col-sm-2"> Confirm Password </label>
              <div class="col-sm-6">
                <div class="input-group">
                  <input id="password_confirmation" type="password" class="form-control"
                         name="password_confirmation" required minlength="3"
                         placeholder="Confirm Password" autocomplete="new-password">
                  <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('password_confirmation', this)">Show</button>
                </div>
                @error('password_confirmation')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-2"></label>
              <div class="col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="/user" class="btn btn-danger">cancel</a>
              </div>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection

@section('footer')
@endsection

@section('js_before')
<script>
function togglePwd(id, btn){
  const input = document.getElementById(id);
  const isPwd = input.type === 'password';
  input.type = isPwd ? 'text' : 'password';
  btn.textContent = isPwd ? 'Hide' : 'Show';
}
</script>
@endsection
