<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use App\Models\Ujian;

class UjianController extends Controller
{

    public function index()
    {
        $data = Ujian::with('matpel')->get();

        return view('ujian.index',compact('data'));
    }

    public function create()
    {
        $matpel = MataPelajaran::all();

        return view('ujian.create',compact('matpel'));
    }

    public function store(Request $request)
    {

        Ujian::create([
            'nama_ujian'=>$request->nama_ujian,
            'id_matpel'=>$request->id_matpel,
            'tanggal'=>$request->tanggal
        ]);

        return redirect('/ujian');
    }

    public function edit($id)
    {
        $data = Ujian::find($id);
        $matpel = MataPelajaran::all();

        return view('ujian.edit',compact('data','matpel'));
    }

    public function update(Request $request,$id)
    {

        Ujian::find($id)->update([
            'nama_ujian'=>$request->nama_ujian,
            'id_matpel'=>$request->id_matpel,
            'tanggal'=>$request->tanggal
        ]);

        return redirect('/ujian');
    }

    public function destroy($id)
    {

        Ujian::find($id)->delete();

        return redirect('/ujian');
    }

}
