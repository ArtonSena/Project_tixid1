@extends('templates.app')

@section('content')
<div class="container my-5">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (xlsx)</a>
    <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Promo</a>
    </div>

    <h5 class="mb-3">Daftar Promo</h5>
    <table class="table table-bordered" id="promosTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Promo</th>
                <th>Tipe</th>
                <th>Diskon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- @forelse ($promo as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->promo_code }}</td>
                    <td>{{ ucfirst($item->type) }}</td>
                    <td>
                        @if($item->type == 'persen')
                            {{ $item->discount }}%
                        @else
                            Rp {{ number_format($item->discount, 0, ',', '.') }}
                        @endif
                    </td>
                    <td>
                    <a href="{{ route('staff.promos.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('staff.promos.delete', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus promo ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada promo.</td>
                </tr>
            @endforelse --}}
        </tbody>
    </table>
</div>
@endsection

@push('script')
    <script>
        $(function () {
            $('#promosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('staff.promos.datatables') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'promo_code', name: 'promo_code' },
                    { data: 'type', name: 'type' },
                    { data: 'discount', name: 'discount' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            })
        })
        </script>
@endpush