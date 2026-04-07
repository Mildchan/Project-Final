@extends('home')

@section('css_before')
<style>
  :root{ --red:#d32f2f; --red-dark:#9a0007; --line:#e6e6e6; --bg-soft:#fffafa; }

  .btn-primary{ background:transparent; border:2px solid var(--red); color:var(--red);
    font-weight:700; border-radius:8px; transition:.18s; }
  .btn-primary:hover{ background:var(--red-dark); border-color:var(--red-dark); color:#fff; }

  .btn-warning{ background:transparent; border:2px solid #f0ad4e; color:#f0ad4e;
    font-weight:700; border-radius:8px; transition:.18s; }
  .btn-warning:hover{ background:#f0ad4e; color:#fff; }

  .btn-info{ background:transparent; border:2px solid var(--red); color:var(--red);
    font-weight:700; border-radius:8px; transition:.18s; }
  .btn-info:hover{ background:var(--red-dark); border-color:var(--red-dark); color:#fff; }

  .btn-danger{ background:transparent; border:2px solid var(--red-dark); color:var(--red-dark);
    font-weight:700; border-radius:8px; transition:.18s; }
  .btn-danger:hover{ background:var(--red-dark); color:#fff; }

  .table { border-color: var(--line); background:#fff; }
  .table thead tr{ background: var(--red); color:#fff; }
  .table thead th{ border-color: var(--red-dark)!important; font-weight:700; }

  .table tbody tr{ background:#fff !important; }

  /* Hover */
  .table.table-hover tbody tr:hover{ background: rgba(211,47,47,.08) !important; }

  .table td, .table th{ vertical-align: middle; }

  .table td .btn{ white-space: nowrap; margin:2px 3px; }
  .col-edit, .col-pwd, .col-del{
    width:110px; min-width:110px; text-align:center; white-space:nowrap;
  }
  @media (max-width: 576px){
    .col-edit, .col-pwd, .col-del{ width:100px; min-width:100px; }
  }

  .pagination .page-link{
    color: var(--red); border:1px solid var(--red); border-radius:6px;
    margin:0 3px; transition:.18s;
  }
  .pagination .page-link:hover{ background:var(--red-dark); color:#fff; border-color:var(--red-dark); }
  .pagination .active .page-link{ background:var(--red); color:#fff; border-color:var(--red); }
</style>
@endsection

@section('content')
<div class="container mt-4">
  <div class="row">
    <div class="col-md-12">

      <h1 class="d-flex justify-content-between align-items-center">
        User data
        <a href="/user/adding" class="btn btn-primary btn-sm">+ Add User</a>
      </h1>

      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="text-center" style="width:70px;">No.</th>
                  <th style="width:25%;">User Name</th>
                  <th style="width:28%;">Email/Username</th>
                  <th style="width:18%;">Phone</th>
                  <th class="col-edit">Edit</th>
                  <th class="col-pwd">PWD</th>
                  <th class="col-del">Delete</th>
                </tr>
              </thead>
              <tbody>
                @forelse($UserList as $row)
                  <tr>
                    <td class="text-center">{{ $UserList->firstItem() + $loop->index }}.</td>
                    <td>{{ $row->user_name }}</td>
                    <td>{{ $row->user_username }}</td>
                    <td>{{ $row->user_phone }}</td>
                    <td class="col-edit">
                      <a href="/user/{{ $row->user_id }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td class="col-pwd">
                      <a href="/user/reset/{{ $row->user_id }}" class="btn btn-info btn-sm">Reset</a>
                    </td>
                    <td class="col-del">
                      <button type="button" class="btn btn-danger btn-sm"
                              onclick="deleteConfirm({{ $row->user_id }})">Delete</button>
                      <form id="delete-form-{{ $row->user_id }}"
                            action="/user/remove/{{ $row->user_id }}"
                            method="POST" style="display:none;">
                        @csrf @method('delete')
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-muted">ไม่มีข้อมูลผู้ใช้</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="mt-3">
        {{ $UserList->links() }}
      </div>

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
