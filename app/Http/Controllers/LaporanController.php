<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{

    public function ujian(Request $request)
    {

        $tanggal = $request->tanggal;

        $data = Ujian::select(
                'ujians.nama_ujian',
                'mata_pelajarans.nama_matpel',
                'ujians.tanggal',
                DB::raw('COUNT(pesertas.id) as jumlah_peserta')
            )
            ->join('mata_pelajarans','ujians.id_matpel','=','mata_pelajarans.id_matpel')
            ->leftJoin('pesertas','ujians.id_ujian','=','pesertas.id_ujian')
            ->when($tanggal,function($query) use ($tanggal){
                $query->whereDate('ujians.tanggal',$tanggal);
            })
            ->groupBy(
                'ujians.nama_ujian',
                'mata_pelajarans.nama_matpel',
                'ujians.tanggal'
            )
            ->get();

        return view('laporan.ujian',compact('data','tanggal'));
    }

    public function jumlahLulus()
    {

        $jumlah = Nilai::where('status_lulus',1)
                    ->distinct('nis')
                    ->count('nis');

        return view('laporan.jumlah_lulus',compact('jumlah'));
    }

    public function tidakLulus()
    {

        $data = Nilai::select(
                'siswas.nama',
                'mata_pelajarans.nama_matpel',
                'nilais.nilai'
            )
            ->join('siswas','nilais.nis','=','siswas.nis')
            ->join('ujians','nilais.id_ujian','=','ujians.id_ujian')
            ->join('mata_pelajarans','ujians.id_matpel','=','mata_pelajarans.id_matpel')
            ->where('nilais.status_lulus',0)
            ->get();

        return view('laporan.tidak_lulus',compact('data'));
    }

}
