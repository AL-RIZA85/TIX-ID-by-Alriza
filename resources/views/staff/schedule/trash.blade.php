@extends('template.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('staff.schedules.index')}}" class="btn btn-primary">kembali</a>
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
            <th>Aksi</th>
        </tr>

        @foreach ($scheduleTrash as $key => $schedule )
        <tr>
            <td>{{$key+1}}</td>
            <td>{{$schedule['cinema']['name'] ??'-'}}</td>
            <td>{{$schedule['movie']['title'] ??'-'}}</td>

            <td class="d-flex">
               <form action="{{route('staff.schedules.restore' , $schedule->id)}}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-danger ms-2">Kembalikan</button>
                </form>
               <form action="{{route('staff.schedules.delete_permanent', $schedule->id)}}" method="POST">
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
