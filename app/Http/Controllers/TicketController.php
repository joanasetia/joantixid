<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Promo;
use App\Models\Schedule;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
 use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function showSeats($scheduleId, $hourId) {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        //jika tidak ditemukan buat defauolt kosong
        $hour = $schedule['hours'] [$hourId] ?? '';
        $seats = TIcket::whereHas('ticketPayment',function($q){
            $q->whereDate('paid_date',now()->format('Y-m-d'));
       })->whereTime('hour',$hour)->pluck('rows_of_seats');
       $seatsFormat = array_merge(...$seats);
      //dd($seatsFormat);
        return view('schedule.show-seats', compact ('schedule', 'hour','seatsFormat'));

    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment',function($q){
            $q->whereDate('booked_date',now()->format('Y-m-d'))->where('paid_date','<>',NULL);

        })->get();
        $ticketNonActive = Ticket::whereHas('ticketPayment',function($q){
            $q->whereDate('booked_date','<',now()->format('Y-m-d'))->whereDate('paid_date','<>',NULL);
        })->get();
        return view('ticket.index',compact('ticketActive','ticketNonActive'));
    }

    public function chartData()
    {
        $mount = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment',function($q) use($mount){
            $q->whereMonth('booked_date',$mount)->where('paid_date','<>',NULL);

        })->get()->groupBy(function($tickets){
            return \Carbon\Carbon::parse($tickets['ticketPayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        $labels= array_keys($tickets);
        $data = [];
        foreach ($tickets as $ticket){
            array_push($data,count($ticket));
        }
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);

    }


        //dd($ticket);
    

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
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'hour'=> 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'actived' => 1,
            'service_fee' => 400 * $request->quantity,
            'hour' =>$request->hour,
        ]);

        //hasilnya dikiirmkan bentuk response json krna nnti dari sini successnya ditangani oleh ajax js
        return response()->json([
            'message' => 'berhasil membuat data tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
        // dd($ticket);
    }

    public function createBarcode(Request $request, $ticketId)
    {
        $barcodeKode = 'TICKET' . $ticketId . rand(1,10);
        //format() : ekstensi file, size() : ukuran gambar, margin():margin luar gambar
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate
        ($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcodes/' . $fileName;
        //larena file bukan dari luar (generate), memindahkannya tidak bisa dgn storeAs gunakan STorage::disk
        //pindahkan gambar ke storage public
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);

        //update total_price pada ticket jika menggunakan promo
        if ($request->promo_id !=null) {
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if ($promo && $promo['type'] == 'percent') {
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            } else {
                $totalPrice = $ticket['total_price'] - $promo['discount'];
            }
            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'berhasil membuat barcode pembayaran', 'data' => $createData]);
    }
    
    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id',$ticketId)->with
        (['promo','ticketPayment'])->first();
        return view('schedule.payment',compact('ticket'));
    }

    public function proofpayment($ticketId)
    {
        $updateData = TicketPayment::where('ticket_id',$ticketId)->update([
            'paid_date' => now()
        ]);

        return redirect()->route('tickets.show',$ticketId);
    }

    /**
     * Display the specified resource.
     */
    public function show(   $ticketId)
    {
        $ticket = Ticket::where('id',$ticketId)->with(['schedule','schedule.cinema','schedule.movie',
        'ticketPayment'])->first();
        return view('schedule.ticket-receipt',compact('ticket'));
    }
    public function exportpdf($ticketId)
    {
        $ticket = Ticket::where('id',$ticketId)->with(['schedule','schedule.cinema','schedule.movie','ticketPayment'])->first()->toArray();
        view()->share('ticket',$ticket);
        $pdf = Pdf::loadView('schedule.pdf',$ticket);
        $filename = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($filename);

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
