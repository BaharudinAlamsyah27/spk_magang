@extends('layouts.admin')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">SPK SAW + ROC</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active">Kriteria & Bobot (ROC)</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('criterias.create') }}" class="btn btn-primary">Tambah Kriteria</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 bg-success alert-dismissible fade show">
        <div class="text-white">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="alert alert-info border-0 bg-info fade show">
            <div class="text-white">
                <strong>Info:</strong> Bobot dihitung otomatis menggunakan metode <strong>Rank Order Centroid (ROC)</strong> berdasarkan urutan prioritas.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Prioritas</th>
                        <th>Nama Kriteria</th>
                        <th>Jenis (Attribute)</th>
                        <th>Bobot ROC (Hasil)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criterias as $c)
                    <tr>
                        <td class="text-center"><span class="badge bg-warning text-dark font-14">Peringkat {{ $c->prioritas }}</span></td>
                        <td>{{ $c->nama_kriteria }}</td>
                        <td>
                            @if($c->jenis == 'benefit')
                                <span class="badge bg-success">Benefit (Untung)</span>
                            @else
                                <span class="badge bg-danger">Cost (Biaya)</span>
                            @endif
                        </td>
                        <td><strong>{{ number_format($c->bobot, 4) }}</strong></td>
                        <td>
                            <a href="{{ route('criterias.edit', $c->id) }}" class="btn btn-sm btn-warning"><i class='bx bxs-edit'></i></a>
                            <form action="{{ route('criterias.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini? Bobot akan dihitung ulang!');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class='bx bxs-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection