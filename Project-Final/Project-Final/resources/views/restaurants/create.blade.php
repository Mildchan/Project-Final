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
  label.col-sm-2{
    font-weight:700; color:#444;
  }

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

  .preview-wrap{
    border:1px solid var(--line);
    border-radius:12px;
    padding:10px;
    background:#fff;
  }
  .preview-aspect{
    width:100%;
    aspect-ratio:16/9;         
    border:1px dashed var(--line);
    border-radius:10px;
    background:#fafafa;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
  }
  .preview-aspect img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:none;               
  }
  .preview-placeholder{
    color:#999; font-size:.95rem;
  }
  .preview-actions{
    display:flex; gap:.5rem; align-items:center; justify-content:space-between;
    margin-top:8px;
  }
  .btn-remove-preview{
    border:1px solid var(--line);
    background:#fff;
    color:#666;
    border-radius:8px;
    padding:.3rem .6rem;
    font-size:13px;
    line-height:1.25;
  }
  .btn-remove-preview:hover{
    background:#f3f3f3;
  }
  .preview-meta{
    font-size:.85rem; color:#666;
  }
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

        <h3 class="form-title">:: Form Add Restaurant ::</h3>

        <form action="/restaurant" method="post" enctype="multipart/form-data">
          @csrf
          {{-- Name --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Restaurant Name</label>
            <div class="col-sm-7">
              <input
                type="text"
                class="form-control"
                name="restaurant_name"
                required
                placeholder="Restaurant Name"
                minlength="3"
                value="{{ old('restaurant_name') }}"
              >
              @if(isset($errors) && $errors->has('restaurant_name'))
                <div class="text-danger">{{ $errors->first('restaurant_name') }}</div>
              @endif
            </div>
          </div>
          {{-- Detail --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Restaurant detail</label>
            <div class="col-sm-7">
              <textarea
                name="restaurant_detail"
                class="form-control"
                rows="4"
                required
                placeholder="Restaurant detail"
              >{{ old('restaurant_detail') }}</textarea>
              @if(isset($errors) && $errors->has('restaurant_detail'))
                <div class="text-danger">{{ $errors->first('restaurant_detail') }}</div>
              @endif
            </div>
          </div>
          {{-- Price --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Price</label>
            <div class="col-sm-6">
              <input
                type="number"
                class="form-control"
                name="restaurant_price"
                required
                placeholder="restaurant_price"
                min="0"
                step="1"
                value="{{ old('restaurant_price') }}"
              >
              @if(isset($errors) && $errors->has('restaurant_price'))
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
                <option value="บุฟเฟต์" {{ old('category')=='บุฟเฟต์' ? 'selected' : '' }}>บุฟเฟต์</option>
                <option value="ตามสั่ง" {{ old('category')=='ตามสั่ง' ? 'selected' : '' }}>ตามสั่ง</option>
              </select>
              @if(isset($errors) && $errors->has('category'))
                <div class="text-danger">{{ $errors->first('category') }}</div>
              @endif
            </div>
          </div>
          {{-- Phone (unique) --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Phone</label>
            <div class="col-sm-6">
              <input
                type="tel"
                class="form-control"
                name="phone"
                required
                placeholder="เช่น 0812345678"
                inputmode="tel"
                pattern="[0-9+\-\s]{8,20}"
                value="{{ old('phone') }}"
              >
              @if(isset($errors) && $errors->has('phone'))
                <div class="text-danger">{{ $errors->first('phone') }}</div>
              @endif
              <small class="text-muted">ตัวเลข 8–20 ตัว อนุญาต + - และช่องว่าง</small>
            </div>
          </div>
          {{-- Map Location (url) --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Map</label>
            <div class="col-sm-7">
              <input
                type="url"
                class="form-control"
                name="map_location"
                placeholder="ลิงก์ Google Maps (https://...)"
                value="{{ old('map_location') }}"
              >
              @if(isset($errors) && $errors->has('map_location'))
                <div class="text-danger">{{ $errors->first('map_location') }}</div>
              @endif
            </div>
          </div>
          {{-- Image + Preview --}}
          <div class="form-group row mb-3">
            <label class="col-sm-2 col-form-label">Pic</label>

            <div class="col-sm-6">
              <input
                id="restaurant_img"
                type="file"
                name="restaurant_img"
                accept="image/*"
                class="form-control"
              >
              @if(isset($errors) && $errors->has('restaurant_img'))
                <div class="text-danger">{{ $errors->first('restaurant_img') }}</div>
              @endif
            </div>
            {{-- กล่องพรีวิวอยู่ขวา (จอเล็กจะลงมาข้างล่าง) --}}
            <div class="col-sm-4 mt-3 mt-sm-0">
              <div class="preview-wrap">
                <div class="preview-aspect">
                  <img id="preview_img" alt="Preview">
                  <span id="preview_placeholder" class="preview-placeholder">ยังไม่ได้เลือกภาพ</span>
                </div>
                <div class="preview-actions">
                  <span id="preview_meta" class="preview-meta"></span>
                  <button type="button" id="btn_remove_preview" class="btn-remove-preview" style="display:none;">
                    ลบรูป
                  </button>
                </div>
              </div>
            </div>
          </div>
          {{-- Actions --}}
          <div class="form-group row mb-2">
            <label class="col-sm-2 col-form-label"></label>
            <div class="col-sm-5 d-flex gap-2">
              <button type="submit" class="btn btn-primary">Insert Restaurant</button>
              <a href="/restaurant" class="btn btn-ghost">cancel</a>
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
<script>
  (function () {
    const input   = document.getElementById('restaurant_img');
    const img     = document.getElementById('preview_img');
    const ph      = document.getElementById('preview_placeholder');
    const meta    = document.getElementById('preview_meta');
    const btnRm   = document.getElementById('btn_remove_preview');

    function resetPreview() {
      img.src = '';
      img.style.display = 'none';
      ph.style.display = 'inline';
      meta.textContent = '';
      btnRm.style.display = 'none';
      input.value = ''; // clear file input
    }

    function formatBytes(bytes) {
      if (!bytes && bytes !== 0) return '';
      const units = ['B','KB','MB','GB'];
      let i = 0, num = bytes;
      while (num >= 1024 && i < units.length - 1) { num /= 1024; i++; }
      return num.toFixed(num < 10 && i > 0 ? 1 : 0) + ' ' + units[i];
    }

    input.addEventListener('change', function(e) {
      const file = this.files && this.files[0] ? this.files[0] : null;
      if (!file) { resetPreview(); return; }

      // ตรวจไฟล์ภาพเบื้องต้น
      if (!file.type.startsWith('image/')) {
        alert('กรุณาเลือกไฟล์รูปภาพเท่านั้น');
        resetPreview();
        return;
      }

      const reader = new FileReader();
      reader.onload = function(evt) {
        img.src = evt.target.result;
        img.style.display = 'block';
        ph.style.display = 'none';
        meta.textContent = file.name + ' • ' + formatBytes(file.size);
        btnRm.style.display = 'inline-flex';
      };
      reader.readAsDataURL(file);
    });

    btnRm.addEventListener('click', resetPreview);
  })();
</script>
@endsection


