@extends('home')

@section('css_before')
<style>
  /* === ใช้ธีมเดียวกับหน้า Member === */
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
    --line:#e6e6e6;
    --yellow:#facc15;
    --yellow-dark:#eab308;
  }

  .btn-primary{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-primary:hover{ background: var(--red-dark); border-color: var(--red-dark); color:#fff; }

  .btn-warning{
    background: transparent;
    border: 2px solid #f0ad4e;
    color: #f0ad4e;
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-warning:hover{ background: #f0ad4e; color:#fff; }

  .btn-danger{
    background: transparent;
    border: 2px solid var(--red-dark);
    color: var(--red-dark);
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-danger:hover{ background: var(--red-dark); color:#fff; }

  .table thead{
    background-color: var(--red);
    color: #fff;
  }

  .table img{ border-radius:8px; object-fit:cover; }

  .badge-buffet{
    background: #fff;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:999px;
    padding:.25rem .6rem;
  }
  .badge-ordermade{
    background: #fff;
    border: 2px solid var(--yellow);
    color: var(--yellow-dark);
    font-weight:700;
    border-radius:999px;
    padding:.25rem .6rem;
  }

  .link-red{
    color: var(--red);
    text-decoration: none;
    font-weight:600;
  }
  .link-red:hover{
    color: var(--red-dark);
    text-decoration: underline;
  }
</style>
@endsection

@section('header')
@endsection

@section('sidebarMenu')
@endsection

@section('content')

  <div class="container mt-4">
    <div class="row"><div class="col-md-12">

      <h3 class="mb-3 d-flex justify-content-between align-items-center">
        Restaurant Management
        <a href="{{ url('/restaurant/adding') }}" class="btn btn-primary btn-sm">+ Add Restaurant</a>
      </h3>

      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th width="5%" class="text-center">No.</th>
                <th width="55%">Restaurant Name & Detail</th>
                <th width="10%" class="text-center">Pic</th>
                <th width="15%" class="text-center">Price</th>
                <th width="7%" class="text-center">Edit</th>
                <th width="8%" class="text-center">Delete</th>
              </tr>
            </thead>

            <tbody>
              @foreach($restaurants as $row)
              <tr>
                <td class="text-center">
                  {{ ($restaurants->currentPage() - 1) * $restaurants->perPage() + $loop->iteration }}.
                </td>

                <td>
                  <b>Name:</b> {{ $row->restaurant_name }}
                  @if(!empty($row->category))
                    @php $cat = trim($row->category); @endphp
                    @if($cat === 'บุฟเฟต์')
                      <span class="badge badge-buffet ms-1">{{ $row->category }}</span>
                    @elseif($cat === 'ตามสั่ง')
                      <span class="badge badge-ordermade ms-1">{{ $row->category }}</span>
                    @else
                      <span class="badge text-bg-secondary ms-1">{{ $row->category }}</span>
                    @endif
                  @endif
                  <br>
                  <b>Detail:</b>
                  {{ \Illuminate\Support\Str::limit($row->restaurant_detail, 120, '...') }}<br>

                  @if(!empty($row->phone))
                    <b>Phone:</b>
                    <a href="tel:{{ preg_replace('/\s+/', '', $row->phone) }}" class="link-red">{{ $row->phone }}</a><br>
                  @endif

                  @if(!empty($row->map_location))
                    <b>Map:</b>
                    <a href="{{ $row->map_location }}" target="_blank" rel="noopener" class="link-red">เปิดแผนที่</a>
                  @endif
                </td>

                <td class="text-center">
                  @if($row->restaurant_img)
                    <img src="{{ asset('storage/' . $row->restaurant_img) }}" width="100" height="70" alt="{{ $row->restaurant_name }}">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>

                <td class="text-end">฿{{ number_format($row->restaurant_price, 2) }}</td>

                <td class="text-center">
                  <a href="{{ url('/restaurant/' . $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                </td>

                <td class="text-center">
                  <button type="button" class="btn btn-danger btn-sm"
                          onclick="deleteConfirm({{ $row->id }})">Delete</button>

                  <form id="delete-form-{{ $row->id }}"
                        action="{{ route('restaurant.remove', $row->id) }}"
                        method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-3">{{ $restaurants->links() }}</div>
    </div></div>
  </div>

@endsection

@section('footer')
@endsection

@section('js_before')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function deleteConfirm(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: 'Do you really want to delete this record?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d32f2f',
      cancelButtonColor: '#9a0007',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        const form = document.getElementById('delete-form-' + id);
        if (form) form.submit();
      }
    });
  }
</script>

@endsection
