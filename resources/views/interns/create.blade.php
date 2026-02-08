@extends('layouts.admin')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Data Master</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('interns.index') }}">Data Peserta</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Baru</li>
            </ol>
        </nav>
    </div>
</div>
<div class="row">
    <div class="col-xl-9 mx-auto">
        <div class="card border-top border-0 border-4 border-primary">
            <div class="card-body p-5">
                <div class="card-title d-flex align-items-center">
                    <div><i class="bx bxs-user me-1 font-22 text-primary"></i></div>
                    <h5 class="mb-0 text-primary">Formulir Peserta Magang</h5>
                </div>
                <hr>
                
                <form class="row g-3" action="{{ route('interns.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf <div class="col-md-6">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="nis_nim" class="form-label">NIS / NIM</label>
                        <input type="text" class="form-control" id="nis_nim" name="nis_nim" required>
                    </div>

                    <div class="col-md-6">
                        <label for="asal_instansi" class="form-label">Asal Sekolah / Kampus</label>
                        <input type="text" class="form-control" id="asal_instansi" name="asal_instansi" placeholder="Contoh: UPGRIS / SMK 1 Brebes" required>
                    </div>

                    <div class="col-md-6">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" name="jurusan">
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Durasi Magang</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-secondary" style="font-size: 12px;">Tanggal Masuk</label>
                                <input type="date" class="form-control" name="tanggal_masuk" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary" style="font-size: 12px;">Tanggal Selesai</label>
                                <input type="date" class="form-control" name="tanggal_selesai" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-5">Simpan Data</button>
                        <a href="{{ route('interns.index') }}" class="btn btn-secondary px-5">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection