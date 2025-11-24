@extends('template.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 150px; height: 200px;">
                    <img src="{{ asset('storage/' . $movie->poster) }}" class="w-100 rounded">
                </div>
                <div class="ms-5 mt-4">
                    <h5>{{ $movie['title'] }}</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><b class="text-secondary">Genre</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['genre'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Durasi</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['duration'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Sutradara</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['director'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Rating usia</b></td>
                            <td class="px-3">:</td>
                            <td><span class="badge bg-danger">{{ $movie['age_rating'] }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Rating & Watchlist -->
            <div class="w-100 mt-5 d-flex justify-content-center">
                <div class="col-6 pe-5 d-flex flex-column align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-2 mb-0">7.3</h3>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <small class="text-muted">5.515 Vote</small>
                </div>
                <div class="col-6 ps-5 d-flex flex-column align-items-start border-start">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-heart text-danger me-2"></i>
                        <b>Masukan watchlist</b>
                    </div>
                    <small class="text-muted mt-2">10.000 Orang</small>
                </div>
            </div>

            <div class="d-flex w-100 bg-light mt-4 p-2 gap-3">
                <div class="dropdown">
                    <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        Bioskop
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach ($movie['schedules'] as $schedule)
                            <li><a class="dropdown-item" href="#">{{ $schedule['cinema']['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" id="dropdownSortir"
                        data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        Sortir
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownSortir">
                        <li><a class="dropdown-item" href="#">Harga</a></li>
                        <li><a class="dropdown-item" href="#">Alfabet</a></li>
                    </ul>
                </div>
            </div>

            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule)
                    <div class="w-100 my-3">
                        <i class="fa-solid fa-building"></i>
                        <b class="ms-2">{{ $schedule['cinema']['name'] }}</b>
                        <br>
                        <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>

                        <div class="d-flex gap-3 ps-3 my-2">
                            @foreach ($schedule['hours'] as $index => $hours)
                                <div class="btn btn-outline-secondary" style="cursor: pointer;"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                    {{ $hours }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                @endforeach
            </div>

            <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
                {{-- javascript untk non aktifin href --}}
                <a href="javascript:void(0)" id="btnOrder"><i class="fa solid fa-ticket"></i> BELI TICKET</a>
            </div>
        </div>
    </div>
@endsection

@push('script')

    <script>
        let selectedScheduleId = null;
        let selectedHourIndex = null;
        let lastClicked = null;

        function selectedHours(scheduleId, hourIndex, el) {
            selectedScheduleId = scheduleId;
            selectedHourIndex = hourIndex;

            if (lastClicked) {
                lastClicked.style.backgroundColor = "";
                lastClicked.style.color = "";
                lastClicked.style.borderColor = "";
            }

            // ubah waarna kotak jadi yang di klik
            // el diambil dari para meter fungsi dengan nilai argumen this di html nya

            el.style.backgroundColor = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";

            lastClicked = el;

            let wrapBtn = document.querySelector("#wrapBtn")
            // HAPUS CLASS CLASSLIST REMOVE
            wrapBtn.classList.remove("bg-light");
            wrapBtn.style.backgroundColor = '#112646';
            // memanggil route web,php di js
            // replace mengganti/mengisi path di namis schedue di web php
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}".replace(':scheduleId', scheduleId).replace(':hourId', hourIndex);
            let btnOrder = document.querySelector('#btnOrder');
            btnOrder.href = url;
            btnOrder.style.color = 'white'
        }
    </script>

@endpush
