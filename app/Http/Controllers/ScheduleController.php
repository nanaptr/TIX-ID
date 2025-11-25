<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Cinema;
use Yajra\DataTables\Facades\DataTables;


class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $cinemas = Cinema::all();
       $movies = Movie::all();
       //karena cinema_id dan movie_id di db hanya berupa angka, untuk mengambil detail relasi gunkan eloquent with()
       //with() : memngambil detail data relasi, diambil dari nama fungsi relasi di model
       $schedules = Schedule::with(['cinema','movie'])->get();

       return view('staff.schedule.index', compact('cinemas','movies','schedules'));
    }

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema_id', function ($schedule) {
                return $schedule->cinema ? $schedule['cinema']['name'] : '-';
            })
            ->addColumn('movie_id', function ($schedule) {
                return $schedule->movie ? $schedule['movie']['title'] : '-';
            })
            ->addColumn('price', function ($schedule) {
                return 'Rp. ' . number_format($schedule['price'], 0, ',', '.');
            })
            ->addColumn('hours', function ($schedule) {
                $hours = is_string($schedule->hours) ? json_decode($schedule->hours, true) : $schedule->hours;

                if (is_array($hours)) {
                    $list = '<ul class="mb-0">';
                    foreach ($hours as $hour) {
                        $list .= "<li>{$hour}</li>";
                    }
                    $list .= '</ul>';
                    return $list;
                }
                return $schedule->hours;
            })
            ->addColumn('btnActions', function ($schedule) {
                $btnEdit = '<a href="' . route('staff.schedules.edit', $schedule['id']) . '" class="btn btn-primary me-2">Edit</a>';
                $btnDelete = '<form action="' . route('staff.schedules.delete', $schedule['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';

                return '<div class="d-flex">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['cinema_id', 'movie_id', 'price', 'hours', 'btnActions'])
            ->make(true);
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
        // dd($request->all());
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'harga harus diisi',
            'price.numeric' => 'harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal 1 data',
            'hours.*.data_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        //pengecekn apakah ada bopskop dan film yang di pilih skrng di dbnya
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id',$request->movie_id)->value('hours');
        $hoursBefore = $hours ??[];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([

            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => json_encode($newHours),

        ]);
        if($createData) {
            return redirect()->route('staff.schedules.index')->with('success','berhasil menanmbahkan data');
        } else {
            return redirect()->route('staff.schedules.index')->with('error','gagal menanmbahkan data');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
            $request->validate([
                'price'=> 'required|numeric',
                'hours.*'=> 'required|date_format:H:i',
            ], [
                'price.required'=> 'Harga harus diisi',
                'price.numeric'=> 'Harga harus diisi dengan angka',
                'hours.*.required'=> 'Jam tayang harus diisi',
                'hours.*.date_format'=> 'Jam tayang harus diisi dengan format jam:menit',
            ]);

            $updateData = Schedule::where('id', $id)->update([
                'price' => $request->price,
                'hours' => $request->hours,
            ]);
            if($updateData){
                return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data');
            } else {
                return redirect() ->back()->with('error', 'gagal! coba lagi');
            }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Schedule  $schedule
     * @return \Illuminate\Http\Response
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'berhasil menghapus data!');
    }

    public function trash(){
        $scheduleTrash = Schedule::with(['cinema','movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'berhasil mengembalikan data ');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('succes', 'berhasil menghapus seutuhnya ');
    }
}
