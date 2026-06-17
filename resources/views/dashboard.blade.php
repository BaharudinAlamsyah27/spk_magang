@extends('layouts.admin')

@section('content')
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
    <div class="col">
        <div class="card radius-10 border-start border-0 border-3 border-info">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Peserta</p>
                        <h4 class="my-1 text-info">{{ $total_peserta }}</h4>
                        <p class="mb-0 font-13">{{ $peserta_aktif }} Aktif, {{ $peserta_selesai }} Selesai</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                        <i class='bx bxs-group'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card radius-10 border-start border-0 border-3 border-danger">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Kriteria</p>
                        <h4 class="my-1 text-danger">{{ $total_kriteria }}</h4>
                        <p class="mb-0 font-13">Pembobotan ROC</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                        <i class='bx bx-slider-alt'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card radius-10 border-start border-0 border-3 border-success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Kandidat Terbaik</p>
                        <h4 class="my-1 text-success">{{ substr($juara_nama, 0, 10) }}..</h4>
                        <p class="mb-0 font-13">Skor: {{ number_format($juara_skor, 4) }}</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                        <i class='bx bxs-trophy'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card radius-10 border-start border-0 border-3 border-warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Metode SPK</p>
                        <h4 class="my-1 text-warning">SAW + ROC</h4>
                        <p class="mb-0 font-13">System Ready</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                        <i class='bx bxs-bar-chart-alt-2'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card radius-10">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <img src="{{ asset('assets/images/logo-icon.png') }}" width="60" alt="" class="rounded-circle p-1 border">
            <div class="ms-3">
                <h5 class="mb-0">Selamat Datang, Admin Dinkominfotik Brebes!</h5>
                <p class="mb-0">Sistem Pendukung Keputusan Penilaian Kinerja Peserta Magang.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="card radius-10">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div><h6 class="mb-0">Akses Cepat</h6></div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('interns.create') }}" class="btn btn-outline-primary"><i class='bx bx-user-plus'></i> Tambah Peserta Magang</a>
                    <a href="{{ route('evaluations.index') }}" class="btn btn-outline-success"><i class='bx bx-edit'></i> Input Penilaian Baru</a>
                    <a href="{{ route('rankings.index') }}" class="btn btn-outline-dark"><i class='bx bx-printer'></i> Lihat Hasil & Cetak Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection