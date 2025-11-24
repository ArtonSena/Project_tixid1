@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <h3 class="my-3">Data Sampah Promo</h3>

        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Promo</th>
                    <th>Tipe</th>
                    <th>Diskon</th>
                    <th>Status Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promo as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->promo_code ?? '-' }}</td>
                        <td>{{ ucfirst($item->type ?? '-') }}</td>
                        <td>
                            @if ($item->type == 'persen')
                                {{ $item->discount }}%
                            @else
                                Rp {{ number_format($item->discount, 0, ',', '.') }}
                            @endif
                        </td>
                        <td>{{ $item->actived ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="d-flex">
                            {{-- Tombol Kembalikan --}}
                            <form action="{{ route('staff.promos.restore', $item->id) }}" method="POST" class="me-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            {{-- Tombol Hapus Permanen --}}
                            <form action="{{ route('staff.promos.deletePermanent', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin mau hapus permanen promo ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada promo di sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
