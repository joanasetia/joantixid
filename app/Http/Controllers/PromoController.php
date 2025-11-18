<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_promo' => 'required',
            'tipe_promo' => 'required',
            'jumlah_potongan' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipe_promo == 'percent' && $value > 100) {
                        $fail('Persen tidak boleh lebih dari 100.');
                    }
                    if ($request->tipe_promo == 'rupiah' && $value < 1000) {
                        $fail('Nominal rupiah minimal 1.000.');
                    }
                },
            ],
        ]);

        Promo::create([
            'promo_code' => $request->kode_promo,
            'type'       => $request->tipe_promo,
            'discount'   => $request->jumlah_potongan,
            'actived'    => 1,
        ]);

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil membuat data');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_promo' => 'required',
            'tipe_promo' => 'required',
            'jumlah_potongan' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipe_promo == 'percent' && $value > 100) {
                        $fail('Persen tidak boleh lebih dari 100.');
                    }
                    if ($request->tipe_promo == 'rupiah' && $value < 1000) {
                        $fail('Nominal rupiah minimal 1.000.');
                    }
                },
            ],
        ]);

        $promo = Promo::findOrFail($id);

        $promo->update([
            'promo_code' => $request->kode_promo,
            'type'       => $request->tipe_promo,
            'discount'   => $request->jumlah_potongan,
        ]);

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil update data');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data');
    }

public function exportExcel()
{
    $filename='promo.xlsx';
    return Excel::download(new PromoExport, $filename);
}


 public function trash()
    {
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promos'));
    }

    /**
     * Restore data dari trash
     */
    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);

        if ($promo) {
            $promo->restore();
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan promo');
        }

        return redirect()->back()->with('error', 'Promo tidak ditemukan');
    }

    /**
     * Hapus permanent dari database
     */
    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus promo selamanya!');
    }
}