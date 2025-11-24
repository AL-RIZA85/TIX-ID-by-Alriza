@extends('template.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.staff.export') }}" class="btn btn-secondary me-2">Export(.xlsx)</a>
            <a href="{{ route('admin.staff.trash') }}" class="btn btn-primary me-2">Data Sampah</a>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-success">Tambah Staff/Admin</a>
        </div>

        <h5>Data Staff/Admin</h5>
        <table class="table table-bordered" id="usersTables">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function () {
        $('#usersTables').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("admin.staff.datatables") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role_badge', name: 'role_badge', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush
