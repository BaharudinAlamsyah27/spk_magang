@extends('layouts.admin')

@section('content')
<div class="card border-top border-0 border-4 border-warning">
    <div class="card-body p-5">
        <div class="card-title d-flex align-items-center">
            <h5 class="mb-0 text-warning">Edit Kriteria: {{ $criteria->nama_kriteria }}</h5>
        </div>
        <hr>
        
        <div class="card-title d-flex align-items-center">
            <h5 class="mb-0 text-warning">Edit Kriteria: {{ $criteria->nama_kriteria }}</h5>
        </div>
        <hr>

        @if ($errors->any())
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
                <div class="text-white">Gagal Update:</div>
                <ul class="text-white mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <form class="row g-3" action="{{ route('criterias.update', $criteria->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="col-md-6">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" class="form-control" name="nama_kriteria" value="{{ old('nama_kriteria', $criteria->nama_kriteria) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Jenis Atribut</label>
                <select class="form-select" name="jenis">
                    <option value="benefit" {{ $criteria->jenis == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin bagus)</option>
                    <option value="cost" {{ $criteria->jenis == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin bagus)</option>
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label">Urutan Prioritas</label>
                <input type="number" class="form-control" name="prioritas" value="{{ old('prioritas', $criteria->prioritas) }}" required>
                <small class="text-muted">Mengubah prioritas akan memicu perhitungan ulang bobot otomatis.</small>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-warning px-5">Update & Hitung Ulang ROC</button>
                <a href="{{ route('criterias.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection