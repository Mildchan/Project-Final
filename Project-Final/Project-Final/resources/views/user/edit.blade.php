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
    <div class="col-sm-12">

      <h3 class="mb-3"> :: form Update User :: </h3>

      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <form action="/user/{{ $user_id }}" method="post" novalidate>
            @csrf
            @method('put')

            <div class="form-group row mb-3">
              <label class="col-sm-2"> User Name </label>
              <div class="col-sm-6">
                <input type="text"
                       class="form-control"
                       name="user_name"
                       required
                       placeholder="name"
                       minlength="3"
                       value="{{ old('user_name', $user_name) }}">
                @error('user_name')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2"> Phone </label>
              <div class="col-sm-6">
                <input type="tel"
                       class="form-control"
                       name="user_phone"
                       required
                       placeholder="phone (10 digits)"
                       inputmode="numeric"
                       pattern="[0-9]{10}"
                       minlength="10"
                       maxlength="10"
                       value="{{ old('user_phone', $user_phone ?? '') }}"
                       oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)">
                @error('user_phone')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-sm-2"> Email/Username </label>
              <div class="col-sm-6">
                <input type="email"
                       class="form-control"
                       name="user_username"
                       required
                       placeholder="email/username"
                       value="{{ old('user_username', $user_username) }}">
                @error('user_username')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="form-group row mb-2">
              <label class="col-sm-2"> </label>
              <div class="col-sm-5 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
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
