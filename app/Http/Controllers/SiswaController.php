<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'alamat' => 'required'
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')
        ->with('success','Data siswa berhasil ditambahkan');
    }

    public function edit($nis)
    {
        $data = Siswa::findOrFail($nis);
        return view('siswa.edit', compact('data'));
    }

    public function update(Request $request,$nis)
    {
        $data = Siswa::findOrFail($nis);

        $data->update($request->all());

        return redirect()->route('siswa.index')
        ->with('success','Data berhasil diupdate');
    }

    public function destroy($nis)
    {
        Siswa::destroy($nis);

        return redirect()->route('siswa.index')
        ->with('success','Data berhasil dihapus');
    }
}
