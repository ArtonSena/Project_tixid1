<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        //with() : memanggil detail relasi, tidak hanya angka di id nya
        //isi with() dari function relasi di model
        $schedules = Schedule::with('cinema', 'movie')->get(); // mengambil data scahedule beserta relasinya cinema dan movie
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    
        public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema_name', fn($s) => $s->cinema->name ?? '-')
            ->addColumn('movie_title', fn($s) => $s->movie->title ?? '-')
            ->addColumn('price_formatted', fn($s) => 'Rp ' . number_format($s->price, 0, ',', '.'))
            ->addColumn('hours_list', fn($s) => implode(', ', $s->hours ?? []))
            ->addColumn('action', function ($s) {
                $btnEdit = '<a href="' . route('staff.schedules.edit', $s->id) . '" class="btn btn-warning btn-sm">Edit</a>';
                $btnDelete = '<form action="' . route('staff.schedules.destroy', $s->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus jadwal ini?\')">Hapus</button>
                            </form>';
                return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|integer',
            //karna hours itu array maka di validasi pake array sis itemnya menggunakan (.*)
            'hours.*' => 'required|date_format:H:i',
        ],[
            'cinema_id.required' => 'Bioskop Harus Di Pilih',
            'movie_id.required' => 'Film Harus Di Pilih',
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga Harus Di Isi Dengan Angka',
            'hours.*.required' => 'Jam Tayang Di Isi Minimal 1 Data',
            'hours.*.date_format' => 'Jam Tayang Harus Diisi Dengan Format Jam:menit',
            //ada penambahan titik sama bintang untuk menandakan array
        ]);

       // cek apakah data bioskop dan film yang dipilih suda ada kalau ada ambil jam nya
        $hours = Schedule::where('cinema_id' , $request->cinema_id)->where('movie_id',$request->movie_id)->value('hours');
        //value ('hours') : dr schedule cmn ambil bagian hours
        //jika belm ada data bioskop dan film hours akan NUll ubah menjadi []
        $hoursBefore = $hours ?? [];
        // gabungkan hours sebleumnya dengan hours yang baru akan akan ditambahkan 
        $mergeHours = array_merge($hoursBefore , $request->hours);
        //jika ada jam duplkat, ambil salah satu
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id'=> $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            //jam penggabungan sblm dan baru dari proses di atas
            'hours' => $newHours,
        ]);

        if ($createData) {
          // Jika data berhasil dibuat, alihkan ke halaman index
          return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menambahkan Data');
        } else {
          // Jika data gagal dibuat, kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->with('error', 'Gagal Coba Lagi');
      }

    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with('cinema', 'movie')->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|integer',
            //karna hours itu array maka di validasi pake array sis itemnya menggunakan (.*)
            'hours.*' => 'required|date_format:H:i',
        ],[
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga Harus Di Isi Dengan Angka',
            'hours.*.required' => 'Jam Tayang Harus Di Isi',
            'hours.*.date_format' => 'Jam Tayang Harus Diisi Dengan Format Jam:menit',
            //ada penambahan titik sama bintang untuk menandakan array
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            //jam penggabungan sblm dan baru dari proses di atas
            'hours' => $request->hours,
        ]);

        if ($updateData) {
          // Jika data berhasil dibuat, alihkan ke halaman index
          return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Mengubah Data');
        } else {
          // Jika data gagal dibuat, kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->with('error', 'Gagal Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menghapus Data');
    }

    public function trash()
    {
        //onlyTrashed() : ambil data yang sudah dihapus
        //with() : memanggil detail relasi, tidak hanya angka di id nya
        //delete_at Bukan null
        $scheduleTrash = Schedule::with('cinema', 'movie')->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
       $schedule = Schedule::onlyTrashed()->find($id);
       //restore() : mengembalikan data yang sudah dihapus(menghapus nilai tanggal delete_at)
       $schedule->restore();
       return redirect()->route('staff.schedules.index')->with('success', 'Data Berhasil Dikembalikan');    
    }

    public function deletePermanent($id)
    {
       $schedule = Schedule::onlyTrashed()->find($id);
       //forceDelete() : menghapus data secara permanen, data hilang bahkan dari database
       $schedule->forceDelete();
       return redirect()->route('staff.schedules.trash')->with('success', 'Data Berhasil Dihapus Permanen');
    }

    public function export()
    {
         return Excel::download(new ScheduleExport, 'data_schedules.xlsx');
    }

    public function showSeats($scheduleId, $hourId)
    {
        $schedule= Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour =$schedule['hours'][$hourId]; // yang hour untuk mengambil data jam semuanya kalau yang idnya secara spesifik
        // Ambil data kursi dengan krateria :
        // 1. ambil data udah di bayar 
        // 2. ticket dibeli di tgl dan jam sesuai yang di click
        $seats = Ticket::where('schedule_id', $scheduleId)->whereHas('ticketPayment', function ($q) {
            //ambil tgl sekarang 
            $date = now()->format('Y-m-d');
            //whereDate : mencari brdasarkan tgl
            $q->whereDate('paid_date', $date);
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        //pluck : memngambil data hanya 1 kolum
        //mengganti array ke 1 dimensi
        $seatsFormat = array_merge(...$seats);
        // ... : speread operator, mengeluarkan isi array . array_merge() menggabungkan isi array . jd mengeluarkan dr dimensi kedua, di gabungkan ke dimensi pertama
        // dd($seatsFormat);
        return view('schedule.show_seats', compact('schedule', 'hour', 'seatsFormat'));
    }
}  
