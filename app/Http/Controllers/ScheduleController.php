<?php

namespace App\Http\Controllers;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\Caster\RedisCaster;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        $schedules = Schedule::with(['cinema','movie'])->get();
        return view('staff.schedule.index',compact('cinemas','movies','schedules'));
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
            'hours.*' => 'required|date_format:H:i'
        ],[
            'cinema_id.required' => 'bioskop harus di pilih',
            'movie_id.required' => 'film harus dipilih',
             'price.required' => 'harga harus diisi ',
            'price.numeric' => 'harga harus di isi angka',
            'hours.*.required' => 'jam tayang harus di isi minimal satu data',
            'hours.*.date_format' => 'jam tayang harus di isi dengan jam:menit',
        ]);
        $hours = Schedule::where('cinema_id',$request->cinema_id)->where('movie_id',
        $request->movie_id)->value('hours');
        $hoursBefore= $hours ?? [];
        $mergeHours = array_merge($hoursBefore,$request->hours);
        $newHours = array_unique($mergeHours);
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newHours,
        ]);
       if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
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
    public function edit($id)
    {
        $schedule = Schedule::where('id',$id)->with(['cinema','movie'])->first();
        return view('staff.schedule.edit',compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $request->validate([
            'price'=> 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga harus di isi',
            'price.numeric' => 'harga harus di isi dengan angka',
            'hours.*.required' => 'Jam tayang harus di isi  maksimal 1 data',
            'hours.*.date_format' => 'jam tayang harus di isi dengan jam:menit',

        ]);

        $updateData = Schedule::where('id',$id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours),
        ]);

        if ($updateData){
            return redirect()-> route('staff.schedules.index')->with('success','berhasl mengubah data');
        
        }else{
            return redirect()->back()->with('eror','gagal coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        schedule::where('id',$id)->delete();
        return redirect()->route('staff.schedules.index')->with('success','berhasil menghapus data!');
    }

    public function trash()
    {
    $schedules = schedule::onlyTrashed()->with(['cinema','movie'])->get();
    return view('staff.schedule.trash',compact('schedules'));
    }
    

   public function restore($id)
    {
        //sebelum dicari, difilter dl diakses hanya yg sudah diapus
        $schedule = Schedule::onlyTrashed()->find($id);
        //restore() : mengembalikan data
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhsil mengembalikan Data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        //forcedelete()
        $schedule->ForceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!');
    }
}