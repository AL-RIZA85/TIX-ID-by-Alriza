<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // tiket aktif : sudah dibayar dn berlaku di hari ini atau besok
        $ticketActive = Ticket::whereHas('ticketPayment', function ($q) {
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '>=', $date);
        })->where('user_id', Auth::user()->id)->get();
        //tiket tidak aktif sudah dibayar dan berlaku di hari kemarin (terlewat)
        //
        $ticketNonActive = Ticket::whereHas('ticketPayment', function ($q) {
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '<', $date);
        })->where('user_id', Auth::user()->id)->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function chart()
    {
        //ambil data tanggal untuk sumbu x dan jumalah ticket untuk sumbu y
        $tickets = Ticket::whereHas('ticketPayment',function($q){

            $q->where('paid_date','<>',NULL);
        })->get()->groupBy(function($ticket){
            return \Carbon\Carbon::parse($ticket->ticketPayment->paid_date)->format('Y-m-d');
        })->toArray();
        // dd($tickets);

        $labels = array_keys($tickets);
        $data = [];

        foreach($tickets as $value){
            array_push($data, count($value));
        }

        return response()->json([
            'labels'=>$labels,
            'data'=>$data,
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
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'tax' => 'required',
            'hour' => 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'tax' => $request->tax,
            'hour' => $request->hour,
            'date' => now(),
            'actived' => 0,//0 sblm dibayar di nonaktifkan dulu

        ]);
        //karna fungsi ini dijalankan lewat js, jadi return (dikembalikannya )bentuk format js
        return response()->json([
            'message' => 'berhasil membuat data ticket',
            'data' => $createData
        ]);
        //
    }

    public function orderPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('schedules.order', compact('ticket', 'promos'));
    }


    public function createQrcode(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required',
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $kodeQr = 'TICKET-' . $ticket['id'];

        $qrcode = QrCode::format('svg')->size(30)->margin(2)->generate($kodeQr);

        $filename = $kodeQr . '.svg';
        $folder = 'qrcode/' . $filename;
        Storage::disk('public')->put($folder, $qrcode);

        $createData = TicketPayment::create([
            'ticket_id' => $ticket['id'],
            'qrcode' => $folder,
            'booked_date' => now(),
            'status' => 'process'
        ]);

        // dd($request->all());

        if ($request->promo_id != NULL) {
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'percent') {
                $discount = $ticket['total_price'] * $promo['discount'] / 100;
            } else {
                $discount = $promo['discount'];
            }

            $totalPriceNew = $ticket['total_price'] - $discount;
            $ticket->update([
                'total_price' => $totalPriceNew,
                'promo_id' => $request->promo_id
            ]);
        }




        return response()->json([
            'message' => 'berhasil membuat data pembayaran dan update promo ticket!',
            'data' => $ticket
        ]);
    }

    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with('ticketPayment', 'promo')->first();
        // dd($ticket);
        return view('schedules.payment', compact('ticket'));
    }

    public function updateStatusPayment(Request $Request, $ticketId)
    {
        $updateData = TicketPayment::where('ticket_Id', $ticketId)->update([

            'status' => 'paid-off',
            'paid_date' => now()
        ]);

        if ($updateData) {
            Ticket::where('id', $ticketId)->update(['actived' => 1]);

        }
        return redirect()->route('tickets.payment.proof', $ticketId);

    }

    public function proofPayment($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first();

        return view('schedules.proof-payment', compact('ticket'));
    }

    public function exportPdf($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first()->toArray();

        view()->share('ticket', $ticket);
        $pdf = Pdf::loadView('schedules.export-pdf', $ticket); // Diperbaiki: 'schedule.export-pdf' menjadi 'schedules.export-pdf'
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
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
