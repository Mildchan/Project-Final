@extends('home')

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

  .btn-danger{
    background: transparent;
    border: 2px solid var(--red-dark);
    color: var(--red-dark);
    font-weight:700;
    border-radius:8px;
    transition: all .2s ease;
  }
  .btn-danger:hover{
    background: var(--red-dark);
    color:#fff;
  }

  .form-control:focus{
    border-color: var(--red);
    box-shadow: 0 0 0 .15rem rgba(211,47,47,.25);
  }
</style>
@endsection

@section('content')
<div class="container mt-4">
  <div class="row"><div class="col-sm-9">
    <h3 class="mb-3"> :: Update Password :: </h3>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <form action="/member/reset/{{ $member_id }}" method="post" novalidate>
          @csrf @method('put')

          {{-- Name --}}
          <div class="form-group row mb-3">
            <label class="col-sm-3 col-form-label"> Name </label>
            <div class="col-sm-8">
              <input type="text" class="form-control" value="{{ $member_name }}" disabled>
            </div>
          </div>

          {{-- Email --}}
          <div class="form-group row mb-3">
            <label class="col-sm-3 col-form-label"> Email </label>
            <div class="col-sm-8">
              <input type="text" class="form-control" value="{{ $member_username }}" disabled>
            </div>
          </div>

          {{-- Password --}}
          <div class="form-group row mb-3">
            <label class="col-sm-3 col-form-label" for="password"> Password </label>
            <div class="col-sm-8">
              <input id="password" type="password" class="form-control"
                     name="password" required minlength="3"
                     placeholder="New password" autocomplete="new-password">
              @error('password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Confirm --}}
          <div class="form-group row mb-4">
            <label class="col-sm-3 col-form-label" for="password_confirmation"> Confirm </label>
            <div class="col-sm-8">
              <input id="password_confirmation" type="password" class="form-control"
                     name="password_confirmation" required minlength="3"
                     placeholder="Confirm password" autocomplete="new-password">
              @error('password_confirmation') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Actions --}}
          <div class="form-group row">
            <label class="col-sm-3"></label>
            <div class="col-sm-8">
              <button type="submit" class="btn btn-primary me-2"> Update </button>
              <a href="/member" class="btn btn-danger">Cancel</a>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div></div>
</div>
@endsection
