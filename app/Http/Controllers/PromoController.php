<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    // Tampilkan semua promo
    public function index()
    {
        $promo = Promo::all();
        return view('staff.promo.index', compact('promo'));
    }

    // Tampilkan form tambah promo
    public function create()
    {
        return view('staff.promo.create');
    }

    public function datatables()
    {
        $promos = Promo::query();

        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('action', function ($promo) {
                $btnEdit = '<a href="' . route('staff.promos.edit', $promo->id) . '" class="btn btn-warning btn-sm me-2">Edit</a>';
                $btnDelete = '<form action="' . route('staff.promos.delete', $promo->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus promo ini?\')">Hapus</button>
                            </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }


        // Simpan promo baru
        public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string|max:255',
            'type' => 'required|in:persen,rupiah',
            'discount' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type == 'rupiah' && $value < 500) {
                        $fail('Diskon rupiah minimal 500.');
                    }
                    if ($request->type == 'persen' && $value > 100) {
                        $fail('Diskon persen maksimal 100.');
                    }
                }
            ],
        ]);

        Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan.');

    }

    // Tampilkan detail promo
    public function show(Promo $promo)
    {
        return view('staff.promos.show', compact('promo'));
    }

    // Tampilkan form edit promo
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    // Update promo
    public function update(Request $request, $id)
{
    $request->validate([
        'promo_code' => 'required|string|max:255',
        'type' => 'required|in:persen,rupiah',
        'discount' => [
            'required',
            'numeric',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->type == 'rupiah' && $value < 500) {
                    $fail('Diskon rupiah minimal 500.');
                }
                if ($request->type == 'persen' && $value > 100) {
                    $fail('Diskon persen maksimal 100.');
                }
            }
        ],
    ]);

    Promo::where('id', $id)->update([
        'promo_code' => $request->promo_code,
        'type' => $request->type,
        'discount' => $request->discount,
    ]);
    return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diupdate.');
    }

    // Hapus promo
    public function destroy($id)
    {
        Promo::where('id', $id)->delete();
        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function export()
    {
        //nama file yang akna di download
        // ekstensi antara xlsx/ccv
        $fileName = "data-promo.xlsx";
        //proses download
        return Excel::download(new PromoExport, $fileName);
    }

    public function trash()
    {
        $promo = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promo'));
    }

    public function restore($id)
    {
        Promo::withTrashed()->where('id', $id)->restore();
        return redirect()->route('staff.promos.trash')->with('success', 'Promo berhasil dikembalikan.');
    }

    public function deletePermanent($id)
    {
        Promo::withTrashed()->where('id', $id)->forceDelete();
        return redirect()->route('staff.promos.trash')->with('success', 'Promo berhasil dihapus permanen.');
    }
}