@extends('home')

@section('css_before')
<style>
  :root{
    --red:#d32f2f;
    --red-dark:#9a0007;
  }

  /* ปุ่มโทนแดงใส hover เข้ม */
  .btn-primary{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-primary:hover{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
  }

  .btn-warning{
    background: transparent;
    border: 2px solid #f0ad4e;
    color: #f0ad4e;
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-warning:hover{
    background: #f0ad4e;
    border-color: #f0ad4e;
    color:#fff;
  }

  .btn-danger{
    background: transparent;
    border: 2px solid var(--red);
    color: var(--red);
    font-weight:700;
    border-radius:8px;
    transition: all .18s ease;
  }
  .btn-danger:hover{
    background: var(--red-dark);
    border-color: var(--red-dark);
    color:#fff;
  }

  .table thead{
    background-color: var(--red);
    color: #fff;
  }
</style>
@endsection

@section('content')
<div class="container mt-4">
  <div class="row"><div class="col-md-12">

    <h3 class="mb-3 d-flex justify-content-between align-items-center">
      Member Data
      <a href="/member/adding" class="btn btn-primary btn-sm">+ Member</a>
    </h3>

    {{-- Flash --}}
    @if(session('ok'))   <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if(session('info')) <div class="alert alert-info">{{ session('info') }}</div> @endif
    @if($errors->has('delete')) <div class="alert alert-danger">{{ $errors->first('delete') }}</div> @endif

    <div class="card border-0 shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th width="5%" class="text-center">No.</th>
              <th width="30%">Member Name</th>
              <th width="20%">Email</th>
              <th width="5%">Edit</th>
              <th width="5%">Delete</th>
            </tr>
          </thead>
          <tbody>
            @forelse($MemberList as $row)
              <tr>
                <td class="text-center">
                  {{ (($MemberList->firstItem() ?? 1) - 1) + $loop->iteration }}.
                </td>
                <td>{{ $row->member_name }}</td>
                <td>{{ $row->member_username }}</td>
                <td class="text-center">
                  <a href="/member/{{ $row->member_id }}" class="btn btn-warning btn-sm">Edit</a>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-danger btn-sm"
                          onclick="deleteConfirm({{ $row->member_id }})">
                    Delete
                  </button>
                  <form id="delete-form-{{ $row->member_id }}"
                        action="/member/remove/{{ $row->member_id }}"
                        method="POST" style="display:none;">
                    @csrf @method('DELETE')
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted">— ไม่มีข้อมูลสมาชิก —</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3">{{ $MemberList->links() }}</div>
  </div></div>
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

