<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intern;
use App\Models\Criteria;
use App\Models\CriteriaScore;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Statistik Dasar
        $total_peserta = Intern::count();
        $peserta_aktif = Intern::where('status', 'Aktif')->count();
        $peserta_selesai = Intern::where('status', 'Selesai')->count();
        $total_kriteria = Criteria::count();

        // 2. Cari Juara 1 (Mini SAW Logic)
        // Kita hitung cepat siapa yang punya skor tertinggi saat ini
        $juara_nama = '-';
        $juara_skor = 0;

        $interns = Intern::where('status', 'Aktif')->get();
        $criterias = Criteria::all();
        
        // Cek dulu apakah sudah ada nilai masuk
        if(CriteriaScore::count() > 0) {
            // Cari Max/Min untuk normalisasi
            $minMax = [];
            foreach ($criterias as $c) {
                $values = CriteriaScore::where('criteria_id', $c->id)->pluck('nilai')->toArray();
                if (empty($values)) { $minMax[$c->id] = 1; continue; }
                $minMax[$c->id] = ($c->jenis == 'benefit') ? max($values) : min($values);
            }

            // Hitung skor setiap peserta
            foreach ($interns as $intern) {
                $total_v = 0;
                foreach ($criterias as $c) {
                    $scoreData = CriteriaScore::where('intern_id', $intern->id)
                                    ->where('criteria_id', $c->id)->first();
                    $val = $scoreData ? $scoreData->nilai : 0;
                    
                    // Normalisasi
                    $r = 0;
                    if ($c->jenis == 'benefit') {
                        $r = $val / $minMax[$c->id];
                    } else {
                        $r = ($val != 0) ? $minMax[$c->id] / $val : 0;
                    }
                    $total_v += ($r * $c->bobot);
                }

                // Cek apakah ini skor tertinggi sejauh ini?
                if ($total_v > $juara_skor) {
                    $juara_skor = $total_v;
                    $juara_nama = $intern->nama_lengkap;
                }
            }
        }

        return view('dashboard', compact(
            'total_peserta', 
            'peserta_aktif', 
            'peserta_selesai', 
            'total_kriteria',
            'juara_nama',
            'juara_skor'
        ));
    }
}