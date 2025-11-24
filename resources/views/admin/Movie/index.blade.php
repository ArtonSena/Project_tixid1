@extends('templates.app')
@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export.xls</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>  
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mb-3">Data film</h5>
        <table class="table table-bordered" id="moviesTable">
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status aktif</th>
                <th>Aksi</th>
            </tr>
            {{-- @foreach ($movies as $key => $item)
                <tr>
                    <th>
                        {{ $key + 1 }}
                    </th>
                    <th>
                        {{-- asset() : memanggil folder public 
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120">
                    </th>
                    <th>{{ $item['title'] }}</th>
                    <th>
                        @if ($item['actived'] == 1)
                            {{-- aktif & non aktif 
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non-Aktif</span>
                        @endif
                    </th>
                    <th class="d-flex">
                        <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail </button>
                        {{-- kalau on berarti eventnya java script 
                        <a href="{{ route('admin.movies.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>

                        <form action="{{ route('admin.movies.destroy', $item['id']) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin mau hapus film ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>

                        @if ($item['actived'] == 1)
                            <form action="{{ route('admin.movies.nonaktifkan', $item['id']) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning ms-2">Non Aktifkan</button>
                            </form>
                        @endif
                    </th>
                </tr>
            @endforeach --}}
        </table>

        {{-- modal --}}
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

{{-- mengisi stack --}}

@push('script')
    <script>
    $(function() {
        $('#moviesTable').DataTable({
            processing: true,
            //data untuk database di proses secara server side (controller)
            serverSide: true,
            //routing menuju fungsi yang memproses data untuk datatables
            ajax: '{{ route('admin.movies.datatables') }}',
            //urutan colomn (td), pastikan urutan sesuai th
            //data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field di model fillable
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'poster_img', name: 'poster_img', orderable: false, searchable: false },
                { data: 'title', name: 'title', orderable: true, searchable: true },
                { data: 'actived_badge', name: 'actived_badge', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
        });
    });

        function showModal(item) {
            let image = "{{ asset('storage/') }}" + "/" + item.poster;
            let content = `
                <img src="${image}" width="120" class="d-block mx-auto my-3">
                <ul>
                    <li>Judul : ${item.title}</li>
                    <li>Durasi : ${item.duration}</li>
                    <li>Genre : ${item.genre}</li>
                    <li>Sutradara : ${item.director}</li>
                    <li>Usia minimal : <span class="badge badge-danger">${item.age_rating}</span></li>
                    <li>Sinopsis : ${item.description}</li>
                </ul>
            `;

            let modalDetailBody = document.querySelector('#modalDetailBody');
            modalDetailBody.innerHTML = content;

            let modalDetail = document.querySelector('#modalDetail');
            new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush
