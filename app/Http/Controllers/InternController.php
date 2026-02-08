<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intern; // Panggil Model Intern

class InternController extends Controller
{
    // MENAMPILKAN DATA (READ)
    public function index()
    {
        // Ambil semua data peserta dari database, urutkan dari yang terbaru
        $interns = Intern::orderBy('created_at', 'desc')->get();
        
        // Kirim data ke tampilan (view)
        return view('interns.index', compact('interns'));
    }

    // 1. Tampilkan Formulir Tambah
    public function create()
    {
        return view('interns.create');
    }

    // 2. Simpan Data ke Database
    public function store(Request $request)
    {
        // 1. Validasi & Ambil Data yang Valid Saja
        // (Otomatis membuang _token)
        $data = $request->validate([
            'nama_lengkap' => 'required',
            'nis_nim' => 'required',
            'asal_instansi' => 'required',
            'jurusan' => 'nullable', // Tambahan: Boleh kosong
            'no_hp' => 'nullable',   // Tambahan: Boleh kosong
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_masuk',
        ]);

        // 2. Simpan Data Bersih
        Intern::create($data);

        // 3. Kembali
        return redirect()->route('interns.index')
                         ->with('success', 'Data peserta berhasil ditambahkan!');
    }
        // 4. Tampilkan Halaman Edit
        public function edit(Intern $intern)
    {
        // $intern otomatis diambil oleh Laravel berdasarkan ID di URL
        return view('interns.edit', compact('intern'));
    }

    // 5. Proses Update Data
    public function update(Request $request, Intern $intern)
    {
        // Validasi sama seperti saat tambah data
        $data = $request->validate([
            'nama_lengkap' => 'required',
            'nis_nim' => 'required',
            'asal_instansi' => 'required',
            'jurusan' => 'nullable',
            'no_hp' => 'nullable',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_masuk',
            'status' => 'required' // Tambahan: Status bisa diedit (Aktif/Selesai)
        ]);

        // Update data di database
        $intern->update($data);

        return redirect()->route('interns.index')
                         ->with('success', 'Data peserta berhasil diperbarui!');
    
    }

    // 6. HAPUS DATA (DESTROY)
    public function destroy(Intern $intern)
    {
        // Hapus data dari database
        $intern->delete();

        // Kembali ke tabel
        return redirect()->route('interns.index')
                         ->with('success', 'Data peserta berhasil dihapus!');
    }
}