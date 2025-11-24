@extends('template.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.staff.index') }}" class="btn btn-primary">Kembali</a>
    </div>

    <h5 class="my-3">Data Sampah Staff</h5>

    {{-- Alert sukses atau error --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($userTrash as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td class="d-flex">
                        <form action="{{ route('admin.staff.restore', $user->id) }}" method="POST" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success btn-sm">Kembalikan</button>
                        </form>

                        <form action="{{ route('admin.staff.delete_permanent', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada data staff di sampah</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
