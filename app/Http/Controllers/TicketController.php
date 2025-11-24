<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\Qrcode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ticket aktif : sudah dibayar dan berlaku di hari ini atau besok 
        $ticketActive = Ticket::whereHas('ticketPayment', function($q) {
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '>=',$date);
        })->where('user_id', Auth::user()->id)->get();
        // ticket tidak aktif : sudah dibayar dan berlaku di hari kemarin
        //ticket sesuai dengan milik akun yang lain
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q) {
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '<',$date);
        })->where('user_id', Auth::user()->id)->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function chartTicket(){
        $tickets = Ticket::whereHas('ticketPayment', function($q){
            $q->where('paid_date','<>', NULL);
        })->get()->groupBy(function($ticket) {
            return \Carbon\Carbon::parse($ticket->ticketPayment->paid_date)->format('Y-m-d');
        })->toArray();
        $labels = array_keys($tickets);// array_keys() : ambil index array 
        $data = [];
        //sumbu y mengambil jumlah value bukan isi value, jadi gunakan count untuk ambil jumlah value
        foreach ($tickets as $value) {
            //simpan jumlah value ke array di atas
            array_push($data, count($value));
        }
        // dd($tickets);
        // di proses lewat JS, jd gunakan response()->json
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'=>'required',
            'schedule_id'=>'required',
            'rows_of_seats'=>'required',
            'quantity'=>'required',
            'total_price'=>'required',
            'tax'=>'required',
            'hour'=>'required',
        ]);
        $createData = Ticket::create([
            'user_id'=>$request->user_id,
            'schedule_id'=>$request->schedule_id,
            'rows_of_seats'=>$request->rows_of_seats,
            'quantity'=>$request->quantity,
            'total_price'=>$request->total_price,
            'tax'=>$request->tax,
            'hour'=>$request->hour,
            'date'=>now(),
            'actived'=> 0,
        ]);

        return response()->json([
            'message'=>'berhasil membuat data tiket',
            'data'=> $createData
        ]);
    }

    public function orderPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema','schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createQrcode (Request $request)
    {
        $ticket = Ticket::find($request['ticket_id']);
        $kodeQr = 'TICKET-' . $ticket['id'];

        //format : svg/png/jpg/jpeg (bentuk gambar qrcode)
        //size : ukuran gambar, margin : margin ke kotak luar qrcode
        //generate : isi qrcode yang akan di buat
        $qrcode = Qrcode::format('svg')->size(30)->margin(2)->generate($kodeQr);

        $filename = $kodeQr . '.svg'; //nama file qrcode yang akan di simpan 
        $folder = 'qrcode/' . $filename; //lokasi gambar
        //simpan gambar ke storage dengan visibility public. put(lokasi,file)
        Storage::disk('public')->put($folder, $qrcode);

        $createData =TicketPayment::create([
            'ticket_id' => $ticket['id'],
            'qrcode'=> $folder, //di db di simpan lokasi gambar qr
            'booked_date'=>now(),
            'status'=> 'process'
        ]);
        // update promo_id pada tickets jika ada promo yang dipilih (bukan null)
        if ($request->promo_id !=NULL) {
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'persen') {
                $discount = $ticket['total_price'] * $promo['discount'] / 100;
            }else{
                $discount = $promo['discount'];
            }
            $totalPriceNew = $ticket['total_price'] - $discount;
            $ticket->update([
            'total_price' => $totalPriceNew,
            'promo_id'=> $request->promo_id
            ]);
        }
        return response()->json([
            'message' => 'Berhasil membuat data pembayaran dan update promo tiket!',
            'data' => $ticket
        ]);
    }

    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id',$ticketId)->with
        ('ticketPayment','promo')->first();
        // dd($ticket);
        return view('schedule.payment', compact('ticket'));
    }


    public function updateStatusPayment(Request $request, $ticketId)
    {
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'status' => 'paid-off',
            'paid_date' => now()
        ]);

        if ($updateData) {
            Ticket::where('id', $ticketId)->update([
                'actived' => 1
            ]);
        }

        return redirect()->route('tickets.payment.proof', $ticketId);
    }

    public function exportPdf($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule','schedule.cinema','schedule.movie','promo','ticketPayment'])->first()->toArray();

        //untuk inisial nama data yang digunakan pada blade pdf
        view()->share('ticket',$ticket);
        //generate file blade di cetak di pdf
        $pdf = Pdf::loadView('schedule.export-pdf',$ticket);
        //penamaan file
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
    }



    public function proofPayment($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule','schedule.cinema','schedule.movie','promo','ticketPayment'])->first();

        return view('schedule.proof-payment', compact('ticket'));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}