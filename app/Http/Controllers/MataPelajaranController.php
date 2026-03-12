<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $data = MataPelajaran::all();
        return view('matpel.index', compact('data'));
    }

    public function create()
    {
        return view('matpel.create');
    }

    public function store(Request $request)
    {
        MataPelajaran::create($request->all());

        return redirect()->route('matpel.index')
        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = MataPelajaran::findOrFail($id);
        return view('matpel.edit', compact('data'));
    }

    public function update(Request $request,$id)
    {
        $data = MataPelajaran::findOrFail($id);

        $data->update($request->all());

        return redirect()->route('matpel.index');
    }

    public function destroy($id)
    {
        MataPelajaran::destroy($id);

        return redirect()->route('matpel.index');
    }
}
