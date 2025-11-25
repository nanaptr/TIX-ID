@extends('templatess.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 150px; height: 200px;">
                    <img src="{{ asset('storage/' . $movie['poster']) }}" alt="" class="w-100">
                </div>
                <div class="ms-5 mt-4">
                    <h5>{{ $movie['title'] }}</h5>
                    <table>
                        <tr>
                            <td><b class="text-secodary">Genre</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['genre'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Durasi</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['duration'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Sutradara</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['director'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Rating Usia</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['age_rating'] }}+</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="w-100 row mt-5">
                <div class="col-6 pe-5">
                    <div class="d-flex flex-column justify-content-end align-items-end">
                        <div class="d-flex align-items-center">
                            <h3 class="text-warning me-2">9.2</h3>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <small>4.414 Vote</small>
                    </div>
                </div>
                <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                    <div class="d-flex align-items-center">
                        <div class="fas fa-heart text-danger me-2"></div>
                        <b>Masukan Watchlist</b>
                    </div>
                    <small>9.000 Orang</small>
                </div>
            </div>
            <div class="d-flex w-100 bg-light mt-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Bioskop</button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Bogor</a></li>
                        <li><a class="dropdown-item" href="#">Jakarta Timur</a></li>
                        <li><a class="dropdown-item" href="#">Jakarta Barat</a></li>
                    </ul>
                </div>
                @php
                  //ambil query params: request()->get('namaquery')
                  //kalau di url ada ?sortirHarga dan nilainya ASC ganti jdi DESC
                  if (request()->get('sortirHarga') == 'ASC') {
                      $sortirHarga = 'DESC';
                  } else if (request()->get('sortirHarga') == "DESC") {
                    //kalau di url ada ?sortirHarga dan nilainya DESC ganti jdi ASC
                      $sortirHarga = 'ASC';
                  } else {
                      //kalau baru pertama kali sort, pake ASC
                      $sortirHarga = 'ASC';

                  }

                  if (request()->get('sortirAlfabet') == 'ASC') {
                      $sortirAlfabet = 'DESC';
                  } else if (request()->get('sortirAlfabet') == "DESC") {
                    //kalau di url ada ?sortirHarga dan nilainya DESC ganti jdi ASC
                      $sortirAlfabet = 'ASC';
                  } else {
                      //kalau baru pertama kali sort, pake ASC
                      $sortirAlfabet = 'ASC';

                  }
                @endphp
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Sortir</button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        {{-- query paramss (?) di url: search, sort, limit
                        form method="GET" atau "href=?" --}}
                        <li><a class="dropdown-item" href="?sortirHarga={{ $sortirHarga }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?sortirAlfabet={{ $sortirAlfabet }}">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule)
                <div class="w-100 my-3">
                    <div class="d-flex justify-content-between">
                        {{--kiri--}}
                    <div>
                        <i class="fas fa-solid fa-building"></i><b class="ms-2">{{$schedule['cinema']['name']}}</b>
                    <br>
                    <small class="ms-3">{{$schedule['cinema']['location']}}</small>
                    </div>
                    {{--kanan--}}
                    <div>
                        <b>Rp. {{ number_format($schedule['price'], 0, ',','.')}}</b>
                    </div>
                    </div>

                    <div class ="d-flex gap-3 ps-3 my-2">
                        @foreach (json_decode($schedule['hours']) as $index=>$hours)
                        {{-- this: mngirim element html yg di klik ke js nya --}}
                        <div class="btn btn-outline-secondary" onclick="selectedHour('{{ $schedule->id }}','{{ $index }}', this)">{{$hours}}</div>
                        @endforeach
                    </div>
                </div>
                <hr>
                @endforeach
                <div class="w-100 p-2 text-center fixed-bottom" id="wrapper-btn">
                    <a href="" id="btn-ticket"><i class="fa-solid fa-ticket"></i> Beli Tiket</a>
                </div>
            </div>
        </div>
    @endsection

    @push('script')
    <script>
    let selectedHours = null;
    let scheduleId = null;
    let lastClickedElement = null;

    function selectedHour(scheduleId, hourId, el) {
        // memindahkan data  dari parameter ke var luar
        selectedHours = hourId;
        selectedSchedule = scheduleId;

        // memberikan styling warna ke kotak jam (element yg di klik)
        if (lastClickedElement) {
            // kalau ad jam yang dipilih jam sblmnya yg
            lastClickedElement.style.background = "";
            lastClickedElement.style.color = "";
            lastClickedElement.style.borderColor = "";
        }

        // beri warna ke element yang baru di klik
        el.style.background = '#112646'; //warna biru
        el.style.color = 'white'; //warna putih
        el.style.borderColor = '#112646'; //warna biru

        // update last clicked element yang baru di klik
        lastClickedElement = el;

        let btnWrappter = document.querySelector("#wrapper-btn");
        let btnTicket =  document.querySelector("#btn-ticket")
        btnWrappter.style.background = "#112646";
        btnTicket.style.color = "white";
        btnWrappter.style.borderColor = "#112646";

        //set route
        let url = "{{ route('schedules.show_seats',['scheduleId' => ':schedule', 'hourId' => ':hour']) }}"
        .replace(':schedule', scheduleId)
        .replace(':hour', hourId);
        //.replace()  => mengganti :schedule dan :hour jadi data yang sebenrnya
        //isi href pada a beli tiket
        btnTicket.href = url;

    }
    </script>
    @endpush