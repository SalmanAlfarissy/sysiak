<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\Ujian;
use App\Models\Matpel;
use App\Models\Nilai;

class DashboardController extends Controller
{

    public function index()
    {

        $jumlah_siswa = Siswa::count();
        $jumlah_ujian = Ujian::count();
        $jumlah_matpel = MataPelajaran::count();
        $jumlah_lulus = Nilai::where('status_lulus',1)->count();

        return view('dashboard',compact(
            'jumlah_siswa',
            'jumlah_ujian',
            'jumlah_matpel',
            'jumlah_lulus'
        ));
    }

}
