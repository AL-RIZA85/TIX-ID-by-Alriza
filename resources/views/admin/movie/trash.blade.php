@extends('template.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.movies.index') }}" class="btn btn-primary">Kembali</a>
    </div>

    <h5 class="my-3">Data Sampah Film</h5>

    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif

    @if (Session::get('error'))
        <div class="alert alert-danger">
            {{ Session::get('error') }}
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Poster</th>
            <th>Judul Film</th>
            <th>Genre</th>
            <th>Durasi</th>
            <th>Aksi</th>
        </tr>

        @forelse ($movieTrash as $key => $movie)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    <img src="{{ asset('storage/' . $movie->poster) }}" width="100" alt="poster">
                </td>
                <td>{{ $movie->title }}</td>
                <td>{{ $movie->genre }}</td>
                <td>{{ $movie->duration }}</td>
                <td class="d-flex">
                    <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST" class="me-2">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success">Kembalikan</button>
                    </form>

                    <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data film yang dihapus</td>
            </tr>
        @endforelse
    </table>
</div>
@endsection
