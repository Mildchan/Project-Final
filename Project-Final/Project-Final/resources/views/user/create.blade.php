@extends('home')

@section('css_before')
<style>
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
    --soft:#fff1f1;
    --ink:#222;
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

  .form-control{
    border: 1px solid var(--line);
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
    <div class="col-sm-9">

      <h3 class="mb-3"> :: form Add User :: </h3>

      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <form action="/user/" method="post" novalidate>
            @csrf

            <div class="form-group row mb-3">
              <label class="col-sm-2" for="user_username"> Username </label>
              <div class="col-sm-6">
                <input id="user_username" type="email" class="form-control"
                       name="user_username" required minlength="3"
                       placeholder="email/username"
                       autocomplete="email"
                       value="{{ old('user_username') }}">
                @if(isset($errors) && $errors->has('user_username'))
                  <div class="text-danger">{{ $errors->first('user_username') }}</div>
                @endif
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2" for="user_password"> Password </label>
              <div class="col-sm-6">
                <input id="user_password" type="password" class="form-control"
                       name="user_password" required minlength="3"
                       placeholder="Password" autocomplete="new-password">
                @if(isset($errors) && $errors->has('user_password'))
                  <div class="text-danger">{{ $errors->first('user_password') }}</div>
                @endif
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2" for="user_name"> Name </label>
              <div class="col-sm-6">
                <input id="user_name" type="text" class="form-control"
                       name="user_name" required minlength="3"
                       placeholder="user name"
                       value="{{ old('user_name') }}">
                @if(isset($errors) && $errors->has('user_name'))
                  <div class="text-danger">{{ $errors->first('user_name') }}</div>
                @endif
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2" for="user_phone"> Phone </label>
              <div class="col-sm-6">
                <input id="user_phone" type="tel" class="form-control"
                       name="user_phone" required placeholder="Phone 10 digits"
                       inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10"
                       value="{{ old('user_phone') }}">
                @if(isset($errors) && $errors->has('user_phone'))
                  <div class="text-danger">{{ $errors->first('user_phone') }}</div>
                @endif
              </div>
            </div>

            <div class="form-group row mb-2">
              <label class="col-sm-2"></label>
              <div class="col-sm-5 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="/user" class="btn btn-danger">Cancel</a>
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
@endsection
