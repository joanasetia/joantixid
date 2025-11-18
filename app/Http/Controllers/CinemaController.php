<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.create',compact('cinemas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bisokop Harus diisi',
            'location.required' => 'Lokasi Bioskop Harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        $createData=Cinema::create([
            'name' =>$request->name,
            'location'=>$request->location
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success',
            'berhasil membuat data!');
        } else{
            return redirect()->back()->with('eror','GAGAL silahkan coba lagi');
        }
        }
            /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
      $cinema = Cinema::find($id);
      dd($cinema);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cinema = Cinema::findOrFail($id);
        $cinema->delete();

         return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus    Cinema');


    }

 public function trash()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    /**
     * Restore data dari trash
     */
    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);

        if ($cinema) {
            $cinema->restore();
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan Cinema');
        }

        return redirect()->back()->with('error', 'cinema tidak ditemukan');
    }

    /**
     * Hapus permanent dari database
     */
    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus cinema selamanya!');
    }
}