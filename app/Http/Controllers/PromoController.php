<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;


class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view("staff.promo.index", compact("promos"));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');

        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code',
            'type' => 'required|in:percent,rupiah',
            'discount' => 'required|numeric|min:1',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Diskon dalam persen tidak boleh lebih dari 100'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 1000) {
            return back()->withErrors(['discount' => 'Diskon dalam rupiah minimal Rp 1.000'])->withInput();
        }

        Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil ditambahkan');



        //
    }

    public function datatables()
    {
        $data = Promo::query(); 

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('type_display', function ($row) {
                return $row->type === 'rupiah'
                    ? 'Rp ' . number_format($row->discount, 0, ',', '.')
                    : $row->discount . ' %';
            })
            ->addColumn('action', function ($row) {
                $edit = '<a href="' . route('staff.promo.edit', $row->id) . '" class="btn btn-sm btn-secondary">Edit</a>';
                $delete = '<form action="' . route('staff.promo.delete', $row->id) . '" method="POST" style="display:inline-block;margin-left:6px;">'
                    . csrf_field() . method_field('DELETE') .
                    '<button class="btn btn-sm btn-danger">Hapus</button></form>';
                return $edit . $delete;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));

        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo, $id)
    {
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code,' . $id,
            'discount' => 'required|numeric|min:1',
            'type' => 'required|in:percent,rupiah',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Diskon dalam persen tidak boleh lebih dari 100'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 500) {
            return back()->withErrors(['discount' => 'Diskon dalam rupiah minimal Rp 1.000'])->withInput();
        }

        $promo = Promo::findOrFail($id);
        $promo->update([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui');

        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dihapus');

        //
    }

    public function export()
    {
        $filename = "data-promo.xlsx";
        return Excel::download(new PromoExport, $filename);
    }
}
