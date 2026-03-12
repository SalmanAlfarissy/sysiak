<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Siswa;
use App\Models\Ujian;
use Illuminate\Http\Request;

class PesertaController extends Controller
{

    public function index()
    {
        $data = Peserta::with(['siswa','ujian'])->get();

        return view('peserta.index',compact('data'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $ujian = Ujian::all();

        return view('peserta.create',compact('siswa','ujian'));
    }

    public function store(Request $request)
    {
        Peserta::create($request->all());

        return redirect()->route('peserta.index');
    }

    public function edit($id)
    {
        $data = Peserta::findOrFail($id);

        $siswa = Siswa::all();
        $ujian = Ujian::all();

        return view('peserta.edit',compact('data','siswa','ujian'));
    }

    public function update(Request $request,$id)
    {
        $data = Peserta::findOrFail($id);

        $data->update($request->all());

        return redirect()->route('peserta.index');
    }

    public function destroy($id)
    {
        Peserta::destroy($id);

        return redirect()->route('peserta.index');
    }
}
