@extends('templatess.app')

@section('content')
<div class="container card my-5 p-4" style="margin-bottom: 20% !important;">
    <div class="card-body">
        <b>{{ $schedule['cinema']['name'] }}</b>
        {{-- now(): ambil tgl hari ini, format:F nama bulan --}}
        <br><b>{{ now()->format('d F, Y') }} - {{ $hour }}</b>
        <div class="alert alert-secondary">
            <i class="fa-solid fa-info text-danger"></i>  Anak berusia 2 tahun wajib membeli tiket!
        </div>
        <div class="w-50 d-block mx-auto my-4">
            <div class="row">
                <div class="col-4 d-flex">
                    <div style="width: 20px; height:20px; background-color: blue; margin-right: 5px"></div>
                    Kursi Terpilih
                </div>
                <div class="col-4 d-flex">
                    <div style="width: 20px; height:20px; background-color: #112646; margin-right: 5px"></div>
                    Kursi Tersedia
                </div>
                <div class="col-4 d-flex">
                    <div style="width: 20px; height:20px; background-color: #eaeaea; margin-right: 5px"></div>
                    Kursi Terjual
                </div>
            </div>
        </div>

        @php
            //array utk looping, range(): membuat rentang tertentu menjadi array
            $rows = range('A','H');
            $cols = range(1,18);
        @endphp
        {{-- looping baris kursi  A-H --}}
        @foreach ($rows as $row)
        {{-- untuk looping 1-18 kesamping bungkus d-flex --}}
        <div class="d-flex justify-content-center align-items-center">
            @foreach ($cols as $col)
            @if ($col == 7)
                {{-- memeberi kotak kosong unutk jarak kursi 6 dan 7 (jalur jalan) --}}
                <div style="width: 50px;"></div>
            @endif

            {{-- in_array('item', 'array'): mencari item didalam array --}}
            @php
                $seat = $row . "-" . $col;
            @endphp
            @if (in_array($seat, $soldSeatsFormat))
             <div style="width: 45px; height: 45px; text-align: center; font-weight: bold; color: black; padding-top: 10px;
            background:#dbdada; margin: 5px; border-radius: 8px;">{{ $row }}-{{ $col }}</div>
            @else
             <div style="width: 45px; height: 45px; text-align: center; font-weight: bold; color: white; padding-top: 10px; cursor: pointer;
            background:#112646; margin: 5px; border-radius: 8px;"
            onclick="selectSeat('{{ $schedule->price }}','{{ $row }}','{{ $col}}', this)">{{ $row }}-{{ $col }}</div>
            @endif
            @endforeach
        </div>

        @endforeach
    </div>
</div>

<div class="fixed-bottom">
    <div class="p-4 bg-light text-center w-100"><b> LAYAR BIOSKOP </b></div>
    <div class="row w-100 bg-light">
        <div class="col-6 py-3 text-center" style="border: 1px solid grey">
            <h5> Total Harga </h5>
            <h5 id="totalPrice">Rp. 0 </h5>
        </div>
        <div class="col-6 py-3 text-center" style="border: 1px solid grey">
            <h5> Kursi dipilih </h5>
            <h5 id="seats"> - </h5>
        </div>
    </div>
    {{-- input: hidden nyimpen nilai yang di perlukan JS utk membuat data. namun di tampilan di sembunyikan --}}
    <input type="hidden" id="user_id" value="{{ Auth::user()->id }}">
    <input type="hidden" id="schedule_id" value="{{ $schedule->id }}">
    <input type="hidden" id="date" value="{{ now() }}">
    <input type="hidden" id="hour" value="{{ $hour }}">
    <div class="w-100 bg-light p-2 text-center" id="btnOrder"><b>RINGKASAN ORDER</b>
    </div>
@endsection

@push('script')
    <script>
        let seats = [];
        function selectSeat(price, row, col, element) {
            // buat format nomor kursi : A-10
            let seat = row + "-" + col;
            //cek ke array seats apakah kursi iini sudah ada di array atau blm (uda perna diklik/blm)
            //indexof() mencari item di array dan mengembalikan indexnya, klo gaada balikannya -1
            let indexSeat = seats.indexOf(seat);
            if (indexSeat === -1) {
                //klo gaada, tambahin ke array
                seats.push(seat);
                //ubah warna kursi jadi biru
                element.style.background = 'blue';
            } else {
                //klo ada, hapus dari array
                //splice(index, 1) : hapus 1 item di index tertentu
                seats.splice(indexSeat, 1);
                //ubah warna kursi jadi abu2
                element.style.background = '#112646';
            }

            totalPrice = price * seats.length; //length: hitung jumlah item di array
            let totalPriceElement = document.querySelector("#totalPrice");
            totalPriceElement.innerText = totalPrice;

            let seatsElement = document.querySelector("#seats");
            //join (', '): megubah array jadi string, dipisah tanda koma
            seatsElement.innerText = seats.join(', ');

            let btnOrder = document.querySelector("#btnOrder");
            if (seats.length > 0) {
                btnOrder.classList.remove('bg-light');
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                //kalau di klik lakukan proses pembuatan data tiket
                btnOrder.onclick = createTicket;
            } else {
                //classlist: mengakses kls HTML, add tambah class remove hapus class
                btnOrder.classList.add('bg-light');
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicket() {
            //ajax(asynchronous javascript and xml): mengakses data didatabase (BE) lewat JS. digunkan dengan jquery($)
            $.ajax({
                url: "{{ route('tickets.store') }}", //route utk proses data
                type: "POST", //http method
                data: {
                    _token: "{{ csrf_token() }}", //token csrf
                    //fillable: value, data yang akan dikiirm ke BE
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    date: $("#date").val(),
                    hour: $("#hour").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPrice,
                    service_fee: 4000 * seats.length,
                },
                success: function(response) {
                    //klo berhasil mau ngapain
                    //window.location.href: pindah halaman lewat js
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order `;
                },
                error: function(xhr) { //kalau error mau ngapain
                    alert('Gagal membuat data tiket!');
                }
            });
        }
    </script>
@endpush