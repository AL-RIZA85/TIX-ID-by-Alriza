@extends('template.app')

@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered" id="moviesTables">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Poster</th>
                    <th>Judul Film</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                {{-- @foreach ($movies as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120" alt="poster">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td>
                        @if ($item['actived'] == 1)
                        <span class="badge bg-success">Aktif</span>
                        @else
                        <span class="badge bg-danger">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="d-flex">
                        <button class="btn btn-secondary me-2" onclick="showModal({{ Js::from($item) }})">Detail</button>
                        <a href="{{ route('admin.movies.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{ route('admin.movies.delete', $item['id']) }}" method="POST"
                            onsubmit="return confirm('Yakin mau hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>

                        @if ($item['actived'] == 1)
                        <form action="{{ route('admin.movies.nonaktif', $item['id']) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="actived" value="0">
                            <button type="submit" class="btn btn-warning">Non-Aktifkan</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach --}}
            </tbody>
        </table>

        {{-- Modal Detail --}}
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>

        $(function () {
            $('#moviesTables').DataTable({
                processing: true,
                // data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                // routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.movies.datatables')}}",
                columns: [
                    {
                        data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poster_img', name: 'poster_img', orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title', name: 'title', orderable: true,
                        searchable: true
                    },
                    {
                        data: 'actived_badge', name: 'actived_badge', orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action', name: 'action', orderable: false,
                        searchable: false
                    },
                ]
            });
        });


        function showModal(movieId) {
            // Fetch data movie dari server
            fetch(`/admin/movie/detail/${movieId}`)
                .then(response => response.json())
                .then(item => {
                    let image = "{{ asset('storage/') }}/" + item.poster;
                    let content = `
                    <div class="text-center">
                        <img src="${image}" width="200" class="mb-3">
                    </div>
                    <ul class="list-group text-start">
                        <li class="list-group-item"><strong>Judul :</strong> ${item.title}</li>
                        <li class="list-group-item"><strong>Durasi :</strong> ${item.duration} menit</li>
                        <li class="list-group-item"><strong>Genre :</strong> ${item.genre}</li>
                        <li class="list-group-item"><strong>Sutradara :</strong> ${item.director}</li>
                        <li class="list-group-item"><strong>Usia Minimal :</strong> <span class="badge bg-danger">${item.age_rating}+</span></li>
                        <li class="list-group-item"><strong>Sinopsis :</strong><br>${item.description}</li>
                    </ul>
                `;
                    document.querySelector("#modalDetailBody").innerHTML = content;
                    new bootstrap.Modal(document.querySelector("#modalDetail")).show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.querySelector("#modalDetailBody").innerHTML = '<p class="text-danger">Error loading movie details</p>';
                    new bootstrap.Modal(document.querySelector("#modalDetail")).show();
                });
        }

    </script>
@endpush
