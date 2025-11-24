@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>Grafik Pembelian tiket</h5>

        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
            </div>
        @endif

        <div class="row mt-4">
            <div class="col-6">
                <h5>Data Pembelian Ticket Bulan {{ now()->format('F') }}</h5>
                <div style="width:100%; height:300px;">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>  
        </div>

        <div class="row mt-4">
            <div class="col-6"></div>
            <h5>Data Film Aktif dan Nonaktif</h5>
            <div style="width:100%; height:300px;">
            <canvas id="chartPie"></canvas>
        </div>

    </div>
@endsection

@push('script')
    <script>
        $(function() {

            // ====================== BAR CHART ======================
            let labelsBar = [];
            let dataBar = [];

            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: "GET",
                success: function(response) {
                    labelsBar = response.labels;
                    dataBar = response.data;
                    showChartBar('chartBar');
                    showChartBar('chartBar2'); // untuk chartBar kedua
                },
                error: function() {
                    alert('Gagal mengambil data chart ticket!');
                }
            });

            function showChartBar(id) {
                const ctx = document.getElementById(id);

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

            // ====================== PIE CHART ======================
            let dataPie = [];

            $.ajax({
                url: "{{ route('admin.movies.chart') }}",
                method: "GET",
                success: function(response) {
                    dataPie = response.data;
                    showChartPie();
                },
                error: function() {
                    alert('Gagal mengambil data chart movie!');
                }
            });

            function showChartPie() {
                const ctx = document.getElementById('chartPie');

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Film Aktif', 'Film Nonaktif'],
                        datasets: [{
                            label: 'Film',
                            data: dataPie,
                            backgroundColor: [
                                'rgb(255, 99, 132)',
                                'rgb(54, 162, 235)'
                            ],
                            hoverOffset: 4
                        }]
                    }
                });
            }

        });
    </script>
@endpush
