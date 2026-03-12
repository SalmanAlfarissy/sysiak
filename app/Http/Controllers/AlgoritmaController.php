<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class AlgoritmaController extends Controller
{

    function reverseString($string)
    {
        if (strlen($string) <= 1) {
            return $string;
        }

        return $this->reverseString(substr($string, 1)) . $string[0];
    }

    public function pembalikString()
    {
        return view('algoritma.string');
    }

    public function prosesString(Request $request)
    {
        $hasil = $this->reverseString($request->text);

        return view('algoritma.string', compact('hasil', 'request'));
    }

    public function bilanganPrima()
    {
        return view('algoritma.prima');
    }

    public function prosesPrima(Request $request)
    {
        $angka = explode(',', $request->angka);
        $prima = [];

        foreach ($angka as $a) {

            $a = trim($a);

            if ($a <= 1) continue;

            $isPrima = true;

            for ($i = 2; $i < $a; $i++) {

                if ($a % $i == 0) {
                    $isPrima = false;
                    break;
                }
            }

            if ($isPrima) {
                $prima[] = $a;
            }
        }

        return view('algoritma.prima', compact('prima', 'request'));
    }


    public function hitungUmur()
    {
        return view('algoritma.umur');
    }

    public function prosesUmur(Request $request)
    {

        $lahir = Carbon::parse($request->tanggal);
        $sekarang = Carbon::now();

        $umur = $lahir->diff($sekarang);

        $tahun = $umur->y;
        $bulan = $umur->m;
        $hari = $umur->d;

        $kabisat = 0;

        for ($i = $lahir->year; $i <= $sekarang->year; $i++) {

            if (($i % 4 == 0 && $i % 100 != 0) || ($i % 400 == 0)) {
                $kabisat++;
            }
        }

        return view('algoritma.umur', compact(
            'tahun',
            'bulan',
            'hari',
            'kabisat',
            'request'
        ));
    }


    public function sortingNilai()
    {
        return view('algoritma.sorting');
    }

    public function prosesSorting(Request $request)
    {

        $angka = explode(',', $request->nilai);

        for ($i = 0; $i < count($angka); $i++) {

            for ($j = $i + 1; $j < count($angka); $j++) {

                if ($angka[$i] > $angka[$j]) {

                    $temp = $angka[$i];
                    $angka[$i] = $angka[$j];
                    $angka[$j] = $temp;
                }
            }
        }

        return view('algoritma.sorting', compact('angka', 'request'));
    }
}
