@extends('layouts.admin')

@section('content')
<div class="card border-top border-0 border-4 border-primary">
    <div class="card-body p-5">
        <div class="card-title d-flex align-items-center">
            <h5 class="mb-0 text-primary">Input Nilai: {{ $intern->nama_lengkap }}</h5>
        </div>
        <hr>
        
        <form action="{{ route('evaluations.update', $intern->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                @foreach($criterias as $c)
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ $c->nama_kriteria }} ({{ $c->jenis }})</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-star'></i></span>
                        <input type="number" step="0.01" class="form-control" 
                               name="nilai[{{ $c->id }}]" 
                               value="{{ $existing_scores[$c->id] ?? 0 }}" 
                               placeholder="0 - 100" required>
                    </div>
                    <small class="text-muted">Prioritas: {{ $c->prioritas }} | Bobot ROC: {{ number_format($c->bobot, 4) }}</small>
                </div>
                @endforeach
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary px-5">Simpan Nilai</button>
                <a href="{{ route('evaluations.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection