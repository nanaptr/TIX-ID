<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Ticket;
use App\Models\Schedule;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function showSeats($scheduleId, $hourId)
    {
       $schedule = Schedule::find($scheduleId);
       $hour = json_decode($schedule['hours'])[$hourId] ?? '' ;
       // pluck : ambil datanya hanya dari 1 field/colum kemudian di satukan di array
       $soldSeats = Ticket::where('schedule_id', $scheduleId)->where('actived', 1)->where('date', now()->format('Y-m-d'))->pluck('rows_of_seats');
       $soldSeatsFormat = [];
       foreach ($soldSeats as $seat){
        // karena $soldseats bentuknya 2 dimensi jadi loop dua kali simpen ke array di atas untuk data 1 dimensi
        foreach ($seat as $item){
            array_push($soldSeatsFormat, $item);
        }
       }
        //dd($soldSeatsFormat);
         return view('schedule.row-seats', compact('schedule', 'hour', 'soldSeatsFormat'));
    }

    public function index()
    {

        $userId = Auth::user()->id;
        // ambil data ticket berdasarkan data siapa yang login
        $ticketActive = Ticket::where('user_id', $userId)->where('actived', 1)->where('date', now()->format('Y-m-d'))->get();
        // ambil data ticket berdasarkan data siapa yang login yang non aktif dn sudah kalduarsa
        $ticketNonActive = Ticket::where('user_id', $userId)->where('date','<>', now()->format('Y-m-d'))->get();
        // '<>' bukan saama dengan
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'date' => 'required',
            'hour' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'service_fee' => 'required'
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'date' => $request->date,
            'hour' => $request->hour,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'service_fee' => $request->service_fee,
            'actived' => 0, //blm aktif sblm di bayar
        ]);

        //karena ini di proses di js jadi return ua juga bentuk reponse json
        return response()->json([
            'message' => 'berhasil membuat data tiket!!',
            'data' => $createData
        ]);
    }

    public function ticketOrderPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createBarcode( Request $request){
        $kodeBarcode = 'TICKET' . $request->ticket_id;

        $qrImage = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($kodeBarcode);

            $filename = $kodeBarcode . '.svg';
            $path ='barcodes/' . $filename;

        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $request->ticket_id,
            'qrcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        $ticket = Ticket::find($request->ticket_id);
        $totalPrice = $ticket->total_price;

        if($request->promo_id != NULL ){
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'percent'){
                $discount = $ticket['total_price'] * ($promo['value'] / 100);
            } else {
                $discount = $promo['discount'];
            }
            $totalPrice = $ticket['total_price'] - $discount;
        }
        $updateTicket = Ticket::where('id', $request->ticket_id)->update([
            'promo_id' => $request->promo_id,
            'total_price' => $totalPrice,
        ]);

        return response()->json([
            'message' => 'berhasil membuat pesanan tiket sementara!!',
            'data' => $createData,
        ]);
    }

    public function ticketPaymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function updateStatusTicket($ticketId)
    {
        $updatePayment = TicketPayment::where('ticket_id', $ticketId)->update(['paid_date' => now()]);
        $updateStatus = Ticket::where('id', $ticketId)->update(['actived' => 1]);
        //di arahkan ke halaman route (web.php) tickets.show untuk munculin tiket
        return redirect()->route('tickets.show', $ticketId);
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ticket  $ticket
     * @return \Illuminate\Http\Response
     */
    public function show($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule','schedule.movie', 'schedule.cinema'])->first();
        return view('schedule.ticket', compact('ticket'));
    }

    public function exportPdf($ticketId)
    {
        // siapkan data yang akan di tampilkan di pdf, hasilnya harus bentuk array (toArray())
        $ticket = Ticket::where('id', $ticketId)->with(['schedule','schedule.movie', 'schedule.cinema', 'ticketPayment'])->first()->toArray();
        // buat nama variable yang akan di gunakan di pdf
        view()->share('ticket', $ticket);
        // menentukan file blade yang akan di cetak dan di kirim jga datanya
        $pdf = Pdf::loadView('schedule.export-pdf', $ticket);
        // dowload pdf dengan nama tertentu
        $fileName = 'TICKET' . $ticketId . '.pdf';
        return $pdf->download($fileName);
    }

    public function dataChart()
    {
        //ambil bulan saat ini
        $month = now()->format('m');
        // hasil collaction (get) , dikelompokan berdasarkan data booked_date
        // toArray ; ubah collection jadi array untuk memudahkan proses pengambilan data
        $tickets = Ticket::where('actived', 1)->whereHas('ticketPayment', function($q) use($month){
            $q->whereMonth('booked_date', $month);
        })->get()->groupBy(function($ticket){
            return Carbon::parse($ticket->ticketPayment->booked_date)->format('Y-m-d');
        })->toArray();
        // dd($tickets);
        //["tanggal" => array[]]
        $labels = array_keys($tickets); // ambil key dari array assoc (tanggal)
        // siapkan wadah unutuk array yang akan berisi angka" jumlah data di tanggal trdbut
        $data = [];
        foreach ($tickets as $ticketGroup){
            // hitung jumlah data di tiap tanggal trsebut
            array_push($data, count($ticketGroup));
        }
        //fungsi akan proses lewat js ,kembalikan response bentuk json
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ticket  $ticket
     * @return \Illuminate\Http\Response
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ticket  $ticket
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ticket  $ticket
     * @return \Illuminate\Http\Response
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
