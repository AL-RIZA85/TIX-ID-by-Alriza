<?php

namespace App\Http\Controllers;
use App\Models\Cinema;
use App\Models\Ticket;
use App\Models\Movie;
use App\Models\Schedule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScheduleExport;
use Yajra\DataTables\Facades\DataTables;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $cinemas = Cinema::all();
        $movies = Movie::all();
        //

        // with mengambil detaoil relasi

        $schedules = Schedule::with(['cinema', 'movie'])->get();


        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karna hours array yg divalidasi isi itemnya menggunakan (.*)
            'hours.*' => 'required|date_format:H:i',
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang diisi minimal 1 data',
            'hours.*.date_format' => 'Jam tayang diisi jam:menit',
        ]);

        //cek apakah data bioskop dan film yg dipilih sudah ada

        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        //value ('hours') : dr schedule cmn ambil bagian hours
        //jika blm ada data bioskop dan film , akan null ubah menjadi[]
        $hoursBefore = $hours ?? [];
        //gabungkan hours sebelumya dengan hours yg baru akan ditamabhakan

        $megreHours = array_merge($hoursBefore, $request->hours);
        //jika ada duplikat, ambil salah satu

        $newHours = array_unique($megreHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,

        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'berhasil menambahkan data');
        } else {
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
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga wajib diisi dengan angka',
            'hours.*.required' => 'Jam tayang diisi minimal 1 data',
            'hours.*.date_format' => 'Jam tayang diisi jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')
                ->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal, coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data');
        //
    }

    public function trash()
    {
        //onlytrashed() -> filter data yg  sudah di hapus , delete at bukan null
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);

        //restore()-> mengembalikan data yg sudah di hapus  (menghapus nilai tanggal paa delete_at)
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Behasil Mengembalikan Data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        //restore()-> mengembalikan data yg sudah di hapus  (menghapus nilai tanggal paa delete_at)
        //forceDelete() -> menghapus data secara permanen , data hilang bahkan dari databasenya
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus Seutuhnya');
    }

    public function export()
    {
        $filename = "data-schedule.xlsx";
        return Excel::download(new ScheduleExport, $filename);

    }

    public function datatables()
    {
        $data = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $editUrl = route('staff.schedules.edit', $row->id);
                $deleteUrl = route('staff.schedules.delete', $row->id);
                return '
                <a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>
                <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            ';
            })
            ->editColumn('price', fn($row) => 'Rp. ' . number_format($row->price, 0, ',', '.'))
            ->editColumn('hours', fn($row) => implode(', ', $row->hours ?? []))
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showSeats($scheduleId, $hourId){
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId];

        $seats = Ticket::where('schedule_id',$scheduleId)->whereHas ('ticketPayment',function($q)
        //ambil tanggal sekarang
        {
            $date = now()->format('Y-m-d');
            //whereDate mencari berdasarkan tanggal

            $q->whereDatE('paid_date',  $date);
                //seats mengambil data hanya satu kolom
            })->whereTime('hour', $hour)->pluck('rows_of_seats');
            //pluck():mengambil data hanya satu column

            $seatFormat = array_merge(...$seats);
            // dd($seatFormat);

        return view('schedules.show-seats', compact('schedule', 'hour', 'seatFormat'));
    }
}
