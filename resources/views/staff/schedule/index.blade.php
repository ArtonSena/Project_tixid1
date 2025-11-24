@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            {{-- Menggunakan button karna untuk modal bukan pindah halaman --}}
            {{-- Jika isi modal berubah,panggil dengan JS, jika tidak berubah dengan Bootstrap --}}
            <a href="{{ route('staff.schedules.export') }}" class="btn btn-secondary me-2">Export.xls</a>
            <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
        </div>
        <h3 class="my-3">Data Jadwal Tayang</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered" id="schedulesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Harga</th>
                    <th>Jadwal Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            {{-- @foreach ($schedules as $key => $schedule)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    {{-- memunculkan detail relasi : $item['namarelasi']['data'] 
                    <td>{{ $schedule->cinema->name ?? '-' }}</td>
                    <td>{{ $schedule->movie->title ?? '-' }}</td>
                    <td>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</td>
                    {{-- karna hours, array munculkan dengan loop  
                    <td>
                        <ul>
                            @foreach ($schedule['hours'] as $hours)
                                <li>{{ $hours }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="d-flex">
                        <a href="{{ route('staff.schedules.edit', $schedule['id']) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('staff.schedules.destroy', $schedule['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                        <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach --}}
        </table>


        {{-- Modal --}}
        {{-- Buat dulu id modal nyaa --}}
        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="#modalAdd" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('staff.schedules.store') }}">
                        {{-- csrf : cross site request forgery, keamanan form biar gak di hack --}}
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Bioskop:</label>
                                <select name="cinema_id" id="cinema_id"
                                    class="form-select @error('cinema_id') is-invalid @enderror">
                                    <option disabled hidden selected> Pilih Bioskop </option>
                                    {{-- Munculkan opsi sesuai data dari cinemas --}}
                                    @foreach ($cinemas as $cinema)
                                        {{-- karna Fk cinema_id perlu data dari cinema,jadi value ambil ['id'], tulisan yang di munculkan nama cinemanya --}}
                                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="movie_id" class="form-label">Film:</label>
                                <select name="movie_id" id="movie_id"
                                    class="form-select @error('movie_id') is-invalid @enderror">
                                    <option disabled hidden selected> Pilih Film </option>
                                    {{-- Munculkan opsi sesuai data dari movies --}}
                                    @foreach ($movies as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('movie_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga:</label>
                                <input type="number" name="price"
                                    class="form-control @error('price') is-invalid @enderror"
                                    @error('price')>
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                    </div>
                                {{-- Jika ada error hours array, ambil 1 error --}}
                                @if ($errors->has('hours.*'))
                                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                                @endif
                                <div class="mb-3">
                                    <label for="hours" class="form-label">Jam Tayang:</label>
                                    <input type="time" name="hours[]"
                                        class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                                    {{-- sediakan tempat untuk penambahan baru dari JS, gunakan id untuk memanggil JS --}}
                                    <div id="aditionalInput"></div> {{-- biar bisa di akses Js Tambah ID --}}
                                    <button class="btn btn-outline-primary btn-lg mt-2" type="button"
                                        onclick="addInput()">+Tambah Input</button>
                                </div>
                                <div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                                        Kembali
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        Kirim
                                    </button>
                                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#schedulesTable').DataTable({
                processing: true,
                //data untuk database di proses secara server side (controller)
                serverSide: true,
                //routing menuju fungsi yang memproses data untuk datatables
                ajax: '{{ route('staff.schedules.datatables') }}',
                //urutan colomn (td), pastikan urutan sesuai th
                //data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field di model fillable
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'cinema_name',
                        name: 'cinema_name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'movie_title',
                        name: 'movie_title',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'price_formatted',
                        name: 'price_formatted',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'hours_list',
                        name: 'hours_list',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
            });
        });

        function addInput() {
            //membuat element baru
            let content = `<input type="time" name="hours[]" id="hours" class="form-control mt-2 ">`;
            //ambil tempat input akan di simpan
            let wadah = document.querySelector("#aditionalInput");
            //Karena input terus bertambah , gunakan +=
            wadah.innerHTML += content;
        }
    </script>
    {{-- pengecekan php jika ada error hours array, ambil 1 error validasi apapun --}}
    @if ($errors->any())
        {{-- Jika ada error, modal jangan ditutup, buka kembali --}}
        <script>
            let modalAdd = document.querySelector('#modalAdd');
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif
@endpush
