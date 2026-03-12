<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Ujian;
use Illuminate\Http\Request;

class NilaiController extends Controller
{

    public function index()
    {
        $data = Nilai::with(['siswa','ujian'])->get();

        return view('nilai.index',compact('data'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $ujian = Ujian::all();

        return view('nilai.create',compact('siswa','ujian'));
    }

    public function store(Request $request)
    {

        $status = $request->nilai >= 75 ? 1 : 0;

        Nilai::create([
            'nis' => $request->nis,
            'id_ujian' => $request->id_ujian,
            'nilai' => $request->nilai,
            'status_lulus' => $status
        ]);

        return redirect()->route('nilai.index');
    }

    public function edit($id)
    {
        $data = Nilai::findOrFail($id);

        $siswa = Siswa::all();
        $ujian = Ujian::all();

        return view('nilai.edit',compact('data','siswa','ujian'));
    }

    public function update(Request $request,$id)
    {

        $status = $request->nilai >= 75 ? 1 : 0;

        $data = Nilai::findOrFail($id);

        $data->update([
            'nis' => $request->nis,
            'id_ujian' => $request->id_ujian,
            'nilai' => $request->nilai,
            'status_lulus' => $status
        ]);

        return redirect()->route('nilai.index');
    }

    public function destroy($id)
    {
        Nilai::destroy($id);

        return redirect()->route('nilai.index');
    }
}
