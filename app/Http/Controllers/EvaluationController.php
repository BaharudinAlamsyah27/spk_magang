<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intern;
use App\Models\Criteria;
use App\Models\CriteriaScore;

class EvaluationController extends Controller
{
    // 1. DAFTAR PESERTA UNTUK DINILAI
    public function index()
    {
        $interns = Intern::where('status', 'Aktif')->get();
        return view('evaluations.index', compact('interns'));
    }

    // 2. FORM INPUT NILAI
    public function edit($intern_id)
    {
        $intern = Intern::findOrFail($intern_id);
        $criterias = Criteria::orderBy('prioritas', 'asc')->get();
        
        // Ambil nilai yang sudah ada (jika mau edit)
        $existing_scores = CriteriaScore::where('intern_id', $intern_id)
                            ->pluck('nilai', 'criteria_id')
                            ->toArray();

        return view('evaluations.form', compact('intern', 'criterias', 'existing_scores'));
    }

    // 3. SIMPAN NILAI
    public function update(Request $request, $intern_id)
    {
        // Loop setiap kriteria untuk disimpan nilainya
        foreach ($request->nilai as $criteria_id => $score) {
            CriteriaScore::updateOrCreate(
                [
                    'intern_id' => $intern_id,
                    'criteria_id' => $criteria_id
                ],
                [
                    'nilai' => $score
                ]
            );
        }

        return redirect()->route('evaluations.index')->with('success', 'Nilai berhasil disimpan!');
    }

    // 4. HALAMAN HASIL PERANKINGAN (SAW ENGINE)
public function rankings()
    {
        $interns = Intern::where('status', 'Aktif')->get();
        
        // Cek jika data kosong
        if ($interns->isEmpty()) {
            return view('evaluations.rankings', ['results' => [], 'criterias' => []]);
        }

        $criterias = Criteria::orderBy('prioritas', 'asc')->get();

        // 1. Cari Nilai Min/Max untuk Normalisasi
        $minMax = [];
        foreach ($criterias as $c) {
            $values = CriteriaScore::where('criteria_id', $c->id)->pluck('nilai')->toArray();
            
            if (empty($values)) {
                $minMax[$c->id] = 1; 
                continue;
            }

            // Benefit = Max, Cost = Min
            $minMax[$c->id] = ($c->jenis == 'benefit') ? max($values) : min($values);
        }

        // 2. Hitung SAW
        $results = [];
        foreach ($interns as $intern) {
            $total_score = 0;
            $r_values = []; // Untuk menyimpan nilai R (Normalisasi)

            foreach ($criterias as $c) {
                $scoreData = CriteriaScore::where('intern_id', $intern->id)
                                ->where('criteria_id', $c->id)->first();
                $val = $scoreData ? $scoreData->nilai : 0;

                // Rumus Normalisasi SAW
                if ($c->jenis == 'benefit') {
                    $r = ($minMax[$c->id] != 0) ? ($val / $minMax[$c->id]) : 0;
                } else {
                    $r = ($val != 0) ? ($minMax[$c->id] / $val) : 0;
                }

                $r_values[] = $r; // Simpan nilai R untuk ditampilkan di tabel
                $total_score += ($r * $c->bobot); // Kalikan dengan bobot ROC
            }

            // MASUKKAN DATA KE ARRAY HASIL
            $results[] = [
                'id' => $intern->id,          // <--- INI YANG TADI HILANG (WAJIB ADA)
                'nama' => $intern->nama_lengkap,
                'instansi' => $intern->asal_instansi,
                'final_score' => $total_score,
                'r_values' => $r_values       // Data nilai normalisasi
            ];
        }

        // 3. Urutkan dari Nilai Tertinggi (Ranking)
        usort($results, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        return view('evaluations.rankings', compact('results', 'criterias'));
    }

    public function printReport()
    {
        // 1. Ambil Data (Sama persis seperti ranking)
        $interns = Intern::where('status', 'Aktif')->get();
        $criterias = Criteria::orderBy('prioritas', 'asc')->get();
        
        $minMax = [];
        foreach ($criterias as $c) {
            $values = CriteriaScore::where('criteria_id', $c->id)->pluck('nilai')->toArray();
            if (empty($values)) { $minMax[$c->id] = 1; continue; }
            $minMax[$c->id] = ($c->jenis == 'benefit') ? max($values) : min($values);
        }

        $results = [];
        foreach ($interns as $intern) {
            $total_score = 0;
            foreach ($criterias as $c) {
                $scoreData = CriteriaScore::where('intern_id', $intern->id)
                                ->where('criteria_id', $c->id)->first();
                $val = $scoreData ? $scoreData->nilai : 0;
                
                $r = ($c->jenis == 'benefit') ? ($val / $minMax[$c->id]) : (($val != 0) ? ($minMax[$c->id] / $val) : 0);
                $total_score += ($r * $c->bobot);
            }
            $results[] = [
                'nama' => $intern->nama_lengkap,
                'instansi' => $intern->asal_instansi,
                'final_score' => $total_score
            ];
        }

        // Urutkan Ranking
        usort($results, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        // 2. Tampilkan Halaman Cetak (Bukan Dashboard)
        return view('evaluations.print', compact('results'));
    }

    // CETAK PER ORANG (TRANSKRIP)
    public function printIndividual($id)
    {
        // 1. KITA TETAP HARUS HITUNG SEMUA DULU (Syarat SAW: Normalisasi butuh Max/Min data global)
        $interns = Intern::where('status', 'Aktif')->get();
        $criterias = Criteria::orderBy('prioritas', 'asc')->get();
        
        // Cari Min/Max
        $minMax = [];
        foreach ($criterias as $c) {
            $values = CriteriaScore::where('criteria_id', $c->id)->pluck('nilai')->toArray();
            if (empty($values)) { $minMax[$c->id] = 1; continue; }
            $minMax[$c->id] = ($c->jenis == 'benefit') ? max($values) : min($values);
        }

        // Hitung Skor Semua Orang
        $results = [];
        foreach ($interns as $intern) {
            $total_score = 0;
            foreach ($criterias as $c) {
                $scoreData = CriteriaScore::where('intern_id', $intern->id)
                                ->where('criteria_id', $c->id)->first();
                $val = $scoreData ? $scoreData->nilai : 0;
                
                $r = ($c->jenis == 'benefit') ? ($val / $minMax[$c->id]) : (($val != 0) ? ($minMax[$c->id] / $val) : 0);
                $total_score += ($r * $c->bobot);
            }
            // PENTING: Kita simpan ID-nya untuk difilter nanti
            $results[] = [
                'id' => $intern->id, 
                'nama' => $intern->nama_lengkap,
                'instansi' => $intern->asal_instansi,
                'final_score' => $total_score
            ];
        }

        // Urutkan Ranking (Biar ketahuan dia ranking berapa)
        usort($results, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        // 2. CARI DATA ORANG YANG MAU DICETAK
        $targetData = null;
        $rank = 1;
        foreach($results as $res) {
            if($res['id'] == $id) {
                $targetData = $res;
                $targetData['rank'] = $rank; // Simpan ranking dia
                break;
            }
            $rank++;
        }

        if(!$targetData) {
            return back()->with('error', 'Data tidak ditemukan');
        }

        // 3. LEMPAR KE VIEW KHUSUS
        return view('evaluations.print_individual', compact('targetData'));
    }
}