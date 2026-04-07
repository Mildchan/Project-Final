@extends('home')

@section('css_before')
<style>
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
    --soft:#fff1f1;
    --ink:#222;
    --line:#e6e6e6;
    --card:#fff;
  }

  .page-wrap{ padding:16px 0 24px; }
  .content-box{
    background:var(--card);
    border:1px solid var(--line);  
    border-radius:14px;
    padding:20px;
    margin:0 auto;
    max-width:1120px;
  }

  .form-title{
    color:var(--ink);       
    font-weight:600;        
    font-size:1.25rem;      
    margin-bottom:12px;
  }

  .form-control, .form-select, input[type="file"]{
    border:1px solid var(--line);
    border-radius:10px;
  }
  .form-control:focus, .form-select:focus{
    border-color:var(--red);
    box-shadow:none;
  }
  label.col-sm-2{ font-weight:700; color:#444; }

  .btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:.45rem;
    border-radius:10px;
    font-weight:700;
    font-size:14px;
    line-height:1.25;
    padding:.5rem .9rem;
    border:2px solid transparent;
    transition:background-color .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease;
  }
  .btn-primary,
  .btn-ghost{
    background:transparent;
    color:var(--red);
    border-color:var(--red);
  }
  .btn-primary:hover,
  .btn-primary:focus,
  .btn-ghost:hover,
  .btn-ghost:focus{
    background:var(--red-dark);
    border-color:var(--red-dark);
    color:#fff;
    box-shadow:0 0 0 3px rgba(211,47,47,.12);
  }
  .btn:focus{ outline:none; }

  .text-danger{ margin-top:6px; }
</style>
@endsection

@section('header')
@endsection

@section('sidebarMenu')   
@endsection

@section('content')
  <div class="page-wrap">
    <div class="container">
      <div class="content-box">

        <h3 class="form-title">:: Form Update Restaurant ::</h3>

        <form action="/restaurant/{{ $id }}" method="post" enctype="multipart/form-data">
          @csrf
          @method('put')

          {{-- Name --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Restaurant Name</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" name="restaurant_name"
                required minlength="3" placeholder="Restaurant Name"
                value="{{ old('restaurant_name', $restaurant_name) }}">
              @if($errors && $errors->has('restaurant_name'))
                <div class="text-danger">{{ $errors->first('restaurant_name') }}</div>
              @endif
            </div>
          </div>

          {{-- Detail --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Restaurant Detail</label>
            <div class="col-sm-7">
              <textarea name="restaurant_detail" class="form-control" rows="5" required
                placeholder="Restaurant detail">{{ old('restaurant_detail', $restaurant_detail) }}</textarea>
              @if($errors && $errors->has('restaurant_detail'))
                <div class="text-danger">{{ $errors->first('restaurant_detail') }}</div>
              @endif
            </div>
          </div>

          {{-- Price --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Price</label>
            <div class="col-sm-6">
              <input type="number" class="form-control" name="restaurant_price"
                required min="0" step="1" placeholder="restaurant_price"
                value="{{ old('restaurant_price', $restaurant_price) }}">
              @if($errors && $errors->has('restaurant_price'))
                <div class="text-danger">{{ $errors->first('restaurant_price') }}</div>
              @endif
            </div>
          </div>

          {{-- Category --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Category</label>
            <div class="col-sm-7">
              <select name="category" class="form-select" required>
                <option value="">-- เลือกประเภท --</option>
                <option value="บุฟเฟต์" {{ old('category',$category)=='บุฟเฟต์'?'selected':'' }}>บุฟเฟต์</option>
                <option value="ตามสั่ง" {{ old('category',$category)=='ตามสั่ง'?'selected':'' }}>ตามสั่ง</option>
              </select>
              @if($errors && $errors->has('category'))
                <div class="text-danger">{{ $errors->first('category') }}</div>
              @endif
            </div>
          </div>

          {{-- Phone --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Phone</label>
            <div class="col-sm-6">
              <input type="tel" class="form-control" name="phone"
                required placeholder="เช่น 0812345678" inputmode="tel" pattern="[0-9+\-\s]{8,20}"
                value="{{ old('phone', $phone) }}">
              @if($errors && $errors->has('phone'))
                <div class="text-danger">{{ $errors->first('phone') }}</div>
              @endif
              <small class="text-muted">ตัวเลข 8–20 ตัว อนุญาต + - และช่องว่าง</small>
            </div>
          </div>

          {{-- Map --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Map</label>
            <div class="col-sm-7">
              <input type="url" class="form-control" name="map_location"
                placeholder="ลิงก์ Google Maps (https://...)" value="{{ old('map_location', $map_location) }}">
              @if($errors && $errors->has('map_location'))
                <div class="text-danger">{{ $errors->first('map_location') }}</div>
              @endif
            </div>
          </div>

          {{-- Image --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Pic</label>
            <div class="col-sm-6">
              <p>old img</p>
              @if(!empty($restaurant_img))
                <img src="{{ asset('storage/' . $restaurant_img) }}" width="200" class="mb-2" alt="current image">
              @else
                <span class="text-muted">-</span>
              @endif
              <p class="mt-2">choose new image</p>
              <input type="file" name="restaurant_img" accept="image/*" class="form-control">
              @if($errors && $errors->has('restaurant_img'))
                <div class="text-danger">{{ $errors->first('restaurant_img') }}</div>
              @endif
            </div>
          </div>

          {{-- Actions --}}
          <div class="form-group row mb-2">
            <label class="col-sm-2"></label>
            <div class="col-sm-5 d-flex gap-2">
              <input type="hidden" name="oldImg" value="{{ $restaurant_img }}">
              <button type="submit" class="btn btn-primary">Update</button>
              <a href="/restaurant" class="btn btn-ghost">Cancel</a> 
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
  @include('sweetalert::alert')
@endsection
