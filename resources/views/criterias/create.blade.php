@extends('layouts.admin')

@section('content')
<div class="card border-top border-0 border-4 border-primary">
    <div class="card-body p-5">
        <div class="card-title d-flex align-items-center">
            <h5 class="mb-0 text-primary">Tambah Kriteria Baru</h5>
        </div>
        <hr>
        <form class="row g-3" action="{{ route('criterias.store') }}" method="POST">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" class="form-control" name="nama_kriteria" placeholder="Contoh: Kedisiplinan" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis Atribut</label>
                <select class="form-select" name="jenis">
                    <option value="benefit">Benefit (Semakin tinggi semakin bagus)</option>
                    <option value="cost">Cost (Semakin rendah semakin bagus)</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Urutan Prioritas (Angka 1 = Paling Penting)</label>
                <input type="number" class="form-control" name="prioritas" placeholder="1" required>
                <small class="text-danger">Jangan masukkan angka prioritas yang sama dengan kriteria lain.</small>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary px-5">Simpan & Hitung ROC</button>
                <a href="{{ route('criterias.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection