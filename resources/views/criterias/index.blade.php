@extends('layouts.admin')

@section('content')
<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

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
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 15%;">Prioritas</th>
                        <th>Nama Kriteria</th>
                        <th>Jenis (Attribute)</th>
                        <th>Bobot ROC (Hasil)</th>
                        <th style="width: 15%;">Aksi</th>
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
                            <div class="d-flex order-actions">
                                <a href="{{ route('criterias.edit', $c->id) }}" class="text-warning bg-light-warning border-0 me-1" title="Edit Kriteria"><i class='bx bxs-edit'></i></a>
                                <form action="{{ route('criterias.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini? Bobot akan dihitung ulang!');">
                                    @csrf @method('DELETE')
                                    <button class="text-danger bg-light-danger border-0" style="padding: 5px 10px; cursor: pointer;" title="Hapus Kriteria"><i class='bx bxs-trash'></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Mengubah tabel kriteria dengan ID 'example' menjadi DataTables fungsional
        $('#example').DataTable({
            // Mengurutkan default tampilan berdasarkan kolom pertama (Prioritas) secara Ascending (terkecil ke terbesar)
            order: [[0, 'asc']], 
            language: {
                search: "Cari Kriteria:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Kriteria tidak ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada kriteria tersedia",
                infoFiltered: "(difilter dari _MAX_ total kriteria)",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush