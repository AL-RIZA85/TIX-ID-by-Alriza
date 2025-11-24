@extends('template.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-primary me-2">Data Sampah</a>
        <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5 class="mt-3">Data Bioskop</h5>

    <!-- PERBAIKAN: Tambahkan ID pada tabel -->
    <table class="table table-bordered" id="cinemasTables">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi Bioskop</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data akan di-load oleh DataTables -->
        </tbody>
    </table>
</div>
@endsection

@push('script')
<script>
    $(function () {
        $('#cinemasTables').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("admin.cinemas.datatables") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'location', name: 'location' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush
