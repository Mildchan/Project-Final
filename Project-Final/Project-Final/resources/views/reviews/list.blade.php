@extends('home')

@section('css_before')
<style>
  /* ===== Red Minimal theme (ใช้เป็นมาตรฐานทุกตาราง) ===== */
  :root{ 
    --red:#d32f2f; 
    --red-dark:#9a0007; 
    --yellow:#facc15; 
    --yellow-dark:#eab308; 
  }

  /* Table header */
  .table thead tr{ background:var(--red); color:#fff; }
  .table thead th{ border-color:var(--red-dark)!important; font-weight:700; }
  .table td{ vertical-align:middle; }

  /* Buttons (ใส + hover เข้ม) */
  .btn-primary{
    background:transparent; border:2px solid var(--red); color:var(--red);
    font-weight:700; border-radius:8px; transition:.18s;
  }
  .btn-primary:hover{ background:var(--red-dark); border-color:var(--red-dark); color:#fff; }

  .btn-danger{
    background:transparent; border:2px solid var(--red-dark); color:var(--red-dark);
    font-weight:700; border-radius:8px; transition:.18s;
  }
  .btn-danger:hover{ background:var(--red-dark); color:#fff; }

  /* Pagination */
  .pagination .page-link{
    color:var(--red); border:1px solid var(--red); border-radius:6px; margin:0 3px; transition:.18s;
  }
  .pagination .page-link:hover{ background:var(--red-dark); color:#fff; border-color:var(--red-dark); }
  .pagination .active .page-link{ background:var(--red); color:#fff; border-color:var(--red); }

  /* Custom */
  .restaurant-link{
    color:var(--red);
    font-weight:700;
    text-decoration:none;
  }
  .restaurant-link:hover{
    color:var(--red-dark);
    text-decoration:none;
  }
  .rating-badge{
    background:var(--yellow);
    color:#111;
    font-weight:700;
  }
</style>
@endsection

@section('content')
<div class="container mt-4">
  <div class="row">
    <div class="col-md-12">

      <h1 class="d-flex justify-content-between align-items-center">
        Reviews
        <a href="{{ route('reviews.index') }}" class="btn btn-primary btn-sm">ดูหน้าแรก</a>
      </h1>

      @if(session('ok'))   <div class="alert alert-success">{{ session('ok') }}</div> @endif
      @if(session('info')) <div class="alert alert-info">{{ session('info') }}</div> @endif
      @if($errors->has('delete')) <div class="alert alert-danger">{{ $errors->first('delete') }}</div> @endif
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      <div class="card border-0">
        <div class="card-body p-0">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th width="5%"  class="text-center">No.</th>
                <th>Restaurant / Member</th>
                <th width="10%" class="text-center">Rating</th>
                <th>Comment</th>
                <th width="14%" class="text-center">Date</th>
                <th width="8%"  class="text-center">Delete</th>
              </tr>
            </thead>
            <tbody>
              @forelse($reviews as $row)
              <tr>
                <td class="text-center">
                  {{ (($reviews->firstItem() ?? 1) - 1) + $loop->iteration }}.
                </td>

                <td>
                  <div>
                    <b>Restaurant:</b>
                    @if($row->restaurant)
                      <a href="{{ url('/detail/'.$row->restaurant->id) }}" 
                         target="_blank" class="restaurant-link">
                        {{ $row->restaurant->restaurant_name }}
                      </a>
                    @else
                      <span class="text-muted">#{{ $row->id }}</span>
                    @endif
                  </div>
                  <div class="text-muted small">
                    <b>Member:</b>
                    {{ $row->member->member_name ?? '-' }}
                    ({{ $row->member->member_username ?? '-' }})
                  </div>
                </td>

                <td class="text-center">
                  <span class="badge rating-badge">{{ $row->review_rating }}/5★</span>
                </td>

                <td>{{ \Illuminate\Support\Str::limit($row->review_comment, 160, '...') }}</td>

                <td class="text-center">
                  @if(!empty($row->dateCreate))
                    {{ \Carbon\Carbon::parse($row->dateCreate)->format('d/m/Y H:i') }}
                  @endif
                </td>

                <td class="text-center">
                  <button type="button" class="btn btn-danger btn-sm"
                          onclick="deleteConfirm({{ $row->review_id }})">
                    Delete
                  </button>
                  <form id="delete-form-{{ $row->review_id }}"
                        action="{{ route('admin.reviews.remove', $row->review_id) }}"
                        method="POST" style="display:none;">
                    @csrf @method('DELETE')
                  </form>
                </td>
              </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted">— ยังไม่มีรีวิว —</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-3">{{ $reviews->links() }}</div>
    </div>
  </div>
</div>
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
