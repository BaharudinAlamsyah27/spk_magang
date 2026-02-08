<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criteria;

class CriteriaController extends Controller
{
    // 1. TAMPILKAN DAFTAR KRITERIA
    public function index()
    {
        // Urutkan berdasarkan prioritas (1, 2, 3...)
        $criterias = Criteria::orderBy('prioritas', 'asc')->get();
        return view('criterias.index', compact('criterias'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('criterias.create');
    }

    // 3. SIMPAN & HITUNG ROC
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'jenis' => 'required',
            'prioritas' => 'required|integer|unique:criterias,prioritas', // Prioritas tidak boleh sama
        ]);

        // Simpan data (Bobot 0 dulu)
        Criteria::create([
            'nama_kriteria' => $request->nama_kriteria,
            'jenis' => $request->jenis,
            'prioritas' => $request->prioritas,
            'bobot' => 0 
        ]);

        // PANGGIL FUNGSI AJAIB ROC
        $this->hitungUlangROC();

        return redirect()->route('criterias.index')->with('success', 'Kriteria ditambahkan & Bobot dihitung ulang!');
    }

    // 4. FORM EDIT
    public function edit(Criteria $criteria)
    {
        return view('criterias.edit', compact('criteria'));
    }

    // 5. UPDATE & HITUNG ROC
    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'jenis' => 'required',
            'prioritas' => 'required|integer|unique:criterias,prioritas,'.$criteria->id,
        ]);

        $criteria->update([
            'nama_kriteria' => $request->nama_kriteria,
            'jenis' => $request->jenis,
            'prioritas' => $request->prioritas,
        ]);

        // HITUNG ULANG LAGI
        $this->hitungUlangROC();

        return redirect()->route('criterias.index')->with('success', 'Kriteria diperbarui & Bobot dihitung ulang!');
    }

    // 6. HAPUS & HITUNG ROC
    public function destroy(Criteria $criteria)
    {
        $criteria->delete();
        
        // HITUNG ULANG KARENA JUMLAH KRITERIA BERKURANG
        $this->hitungUlangROC();

        return redirect()->route('criterias.index')->with('success', 'Kriteria dihapus & Bobot disesuaikan!');
    }

    // ==========================================
    // RUMUS INTI SKRIPSI (ALGORITMA ROC)
    // ==========================================
    private function hitungUlangROC()
    {
        // Ambil semua kriteria urut dari prioritas 1, 2, 3...
        $all_criteria = Criteria::orderBy('prioritas', 'asc')->get();
        $total_kriteria = $all_criteria->count();

        // Loop setiap kriteria untuk cari bobotnya
        foreach ($all_criteria as $index => $criteria) {
            // Urutan (Ranking) ke berapa? (Index mulai dari 0, jadi +1)
            $rank = $index + 1; 
            
            // Rumus ROC: Penjumlahan pecahan 1/k
            $sum = 0;
            for ($i = $rank; $i <= $total_kriteria; $i++) {
                $sum += (1 / $i);
            }
            
            // Hasil akhir bobot
            $bobot = $sum / $total_kriteria;

            // Update ke database
            $criteria->update(['bobot' => $bobot]);
        }
    }
}