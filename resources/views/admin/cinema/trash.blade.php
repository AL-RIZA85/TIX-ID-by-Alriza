@extends('template.app')

@section('content')
      <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.cinemas.index')}}" class="btn btn-primary">kembali</a>
        </div>

    <h5 class="my-3">Data  Sampah Jadwal Tayangan</h5>

    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif


    {{-- Alert sukses --}}


    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Lokasi bioskop</th>
            <th>Aksi</th>
        </tr>

        @foreach ($cinemaTrash as $key => $cinema )
        <tr>
            <td>{{$key+1}}</td>
            <td>{{ $cinema->name }}</td>
            <td>{{ $cinema->location }}</td>


            <td class="d-flex">
               <form action="{{ route('admin.cinemas.restore', $cinema->id) }}" method="POST" class="me-2">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-danger ms-2">Kembalikan</button>
                </form>
                 <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger ms-2">Hapus</button>
                </form>

            </td>
        </tr>

        @endforeach
        {{-- isi data nanti di sini --}}
    </table>

    <!-- Modal Tambah Data -->

</div>

@endsection
