@extends('template.app')

@section('content')
    <div class="container mt-5">
        <h5>grafik pembelian tiket</h5>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}
                <b>selamat datang, {{ Auth::user()->name }}</b>
            </div>
        @endif
        <div class="row">
            <div class="col-6">
                <h5>Data Pembelian Tiket Bulan {{ now()->format('F') }}</h5>
                <canvas id="chartBar"></canvas>
            </div>
            <div class="col-6">
                <h5>permbandingan film aktif & non aktif</h5>
                <canvas id="chartPie"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            let labelsBar = [];
            let dataBar = [];
            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: "GET",
                success: function(response) {
                    labelsBar = response.labels;
                    dataBar = response.data;
                    //fungsi konfigurasi chartnya
                    showChartBar();

                },
                error: function(err) {
                    alert('Gagagl mengambil Data chart Tiket!');
                }
            });

            let = dataPie = [];
            $.ajax({
                url: "{{ route('admin.movies.chart') }}",
                method: "GET",
                success: function(response) {
                    dataPie = response.data;
                    showChartPie();
                },
                error: function(err) {
                    alert('gagal mengambil data chart film');
                }

            })

            function showChartBar() {
                const ctx = document.getElementById('chartBar');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labelsBar,
                        datasets: [{
                            label: '# of Votes',
                            data: dataBar,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            function showChartPie() {
                const ctx2 = document.getElementById('chartPie');
                new Chart(ctx2, {
                        type: 'pie',
                        data: {
                            labels: [
                                'film Aktif',
                                'Film Non Aktif',

                            ],
                            datasets: [{
                                label: 'perbandingan data film aktif dan non aktif',
                                data: dataPie,
                                backgroundColor: [
                                    'rgb(255, 99, 132)',
                                    'rgb(54, 162, 235)',

                                ],
                                hoverOffset: 4
                            }]

                    }
                });

        }})
    </script>
@endpush
