@extends('layouts.admin')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Data Master</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('interns.index') }}">Data Peserta</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Peserta</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-xl-9 mx-auto">
        <div class="card border-top border-0 border-4 border-warning">
            <div class="card-body p-5">
                <div class="card-title d-flex align-items-center">
                    <div><i class="bx bxs-edit me-1 font-22 text-warning"></i></div>
                    <h5 class="mb-0 text-warning">Edit Data: {{ $intern->nama_lengkap }}</h5>
                </div>
                <hr>
                
                <form class="row g-3" action="{{ route('interns.update', $intern->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap', $intern->nama_lengkap) }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">NIS / NIM</label>
                        <input type="text" class="form-control" name="nis_nim" value="{{ old('nis_nim', $intern->nis_nim) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Asal Instansi</label>
                        <input type="text" class="form-control" name="asal_instansi" value="{{ old('asal_instansi', $intern->asal_instansi) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jurusan</label>
                        <input type="text" class="form-control" name="jurusan" value="{{ old('jurusan', $intern->jurusan) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. HP</label>
                        <input type="text" class="form-control" name="no_hp" value="{{ old('no_hp', $intern->no_hp) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Magang</label>
                        <select class="form-select" name="status">
                            <option value="Aktif" {{ $intern->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Selesai" {{ $intern->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Diberhentikan" {{ $intern->status == 'Diberhentikan' ? 'selected' : '' }}>Diberhentikan</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Durasi Magang</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="text-secondary" style="font-size:12px;">Mulai</label>
                                <input type="date" class="form-control" name="tanggal_masuk" value="{{ $intern->tanggal_masuk }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-secondary" style="font-size:12px;">Selesai</label>
                                <input type="date" class="form-control" name="tanggal_selesai" value="{{ $intern->tanggal_selesai }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-warning px-5">Update Data</button>
                        <a href="{{ route('interns.index') }}" class="btn btn-secondary px-5">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection