<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi data
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama bioskop wajib diisi',
            'location.required' => 'Lokasi wajib diisi',
            'location.min' => 'Lokasi minimal 10 karakter',
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);

        if($createData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data baru');
        } else {
            return redirect()->route('admin.cinemas.index')->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));  
    }

        public function datatables(){
        $cinemas = Cinema::query();

        return datatables::of($cinemas)
            ->addIndexColumn()
            ->addColumn('action', function ($cinema) {
                $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-warning btn-sm me-2">Edit</a>';
                $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama bioskop wajib diisi',
            'location.required' => 'Lokasi wajib diisi',
            'location.min' => 'Lokasi minimal 10 karakter',
        ]);
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if($updateData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->route('admin.cinemas.index')->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if($schedules > 0){
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data, data tertaut dengan jadwal tayang film');
        }
       Cinema::where('id',$id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data');
    }

     public function export()
    {
        //nama file yang akna di download
        // ekstensi antara xlsx/ccv
        $fileName = "data-Cinema.xlsx";
        //proses download
        return Excel::download(new CinemaExport, $fileName);
    }

    public function trash()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    public function restore($id)
    {
       $cinema = Cinema::onlyTrashed()->find($id);
       //restore() : mengembalikan data yang sudah dihapus(menghapus nilai tanggal delete_at)
       $cinema->restore();
       return redirect()->route('admin.cinemas.index')->with('success', 'Data Berhasil Dikembalikan');    
    }

    public function deletePermanent($id)
    {
       $cinema = Cinema::onlyTrashed()->find($id);
       //forceDelete() : menghapus data secara permanen, data hilang bahkan dari database
       $cinema->forceDelete();
       return redirect()->route('admin.cinemas.trash')->with('success', 'Data Berhasil Dihapus Permanen');
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        //whereHas (nama relasi',function (q) {..} argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi) opsional)
        //whereHas ('namarelasi')-> Movie::whereHas('schedules') mengambil data film hanya yang memiliki relasi schedule
        //whereHas ('namarelasi', function(q){...}) -> Schadule::whereHas('movie', function(q) {q->where('actived','1')}) mengambil data jadwal yang memiliki relasi movie dengan kondisi movie actived = 1
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie',)->whereHas('movie', function($q){
            $q->where('actived', '1');
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }

}