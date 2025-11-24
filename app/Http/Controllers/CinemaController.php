<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }


    public function datatables()
    {
        $cinemas = Cinema::query();

        return DataTables::of($cinemas)
            ->addIndexColumn()
            ->addColumn('action', function ($cinema) {
                $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-primary me-2">Edit</a>';

                $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger" onclick="return confirm(\'Yakin mau hapus data ini?\')">Hapus</button>
                </form>';

                return $btnEdit . $btnDelete;
            })
            ->rawColumns(['action'])
            ->make(true);
    }



    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'nama bioskop harus diisi',
            'location.required' => 'lokasi harus diisi',
            'location.min' => 'lokasi diisi minimal 10 karakter',
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data Baru');
        } else {
            return redirect()->back()->with('error', 'gagal silahkan coba lagi')->withInput();
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    public function create()
    {
        return view('admin.cinema.create');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $cinema = Cinema::find($id);
        //add
        // dd($cinema->toArray());
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'nama bioskop harus diisi',
            'location.required' => 'lokasi harus diisi',
            'location.min' => 'lokasi diisi minimal 10 karakter',

        ]);

        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'berhasil  mengubah data');
        } else {
            return redirect()->back()->with('eror', 'Gagal Silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'tidak dapat mengahpus data bioskop data tersebut tertaut dengan jadwal tayang');
        }
        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data');

    }

    public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));


    }

    public function restore($id)
    {
        Cinema::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.cinemas.trash')->with('success', 'Data berhasil dikembalikan');

    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);

        if (!$cinema) {
            return redirect()->route('admin.cinemas.trash')
                ->with('error', 'Data tidak ditemukan.');
        }

        $cinema->forceDelete();
        return redirect()->route('admin.cinemas.trash')
            ->with('success', 'Data berhasil dihapus permanen');
    }


    public function export()
    {
        $filename = "data-cinema.xlsx";
        return Excel::download(new CinemaExport, $filename);

    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedules.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        //whereHas ('nama relasi ), function($q) {..}:argument 1(nama relasi ) wanjib , argument 2 ( func untuk filter pada relasi ) optional )
        //whereHas ('nama relasi )->Movie::whereHas('schedule)mengambil data film  hanya yang memilik relasi (memiliki data )schedules
        //whereHas('nama relasi' , function ($q) {...} )-> Schedule::whereHas ('movie',function ($q) {$q->where ('actived',1)}) mengambil data schedule hanya yang memiliki relasi (memiliki data) movie dan nilai actived pada mevienya 1
        $schedules = Schedule::where('cinema_id', $cinema_id)
            ->with('movie')
            ->whereHas('movie', function ($q) {
                $q->where('actived', 1);
            })
            ->get();

        return view('schedules.cinema-schedules', compact('schedules'));

    }
}

