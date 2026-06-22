@extends('layouts.admin')

@section('content')
<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Data Master</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Peserta Magang</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <div class="btn-group">
            <a href="{{ route('interns.create') }}" class="btn btn-primary">Tambah Peserta Baru</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
        <div class="d-flex align-items-center">
            <div class="font-35 text-white"><i class='bx bxs-check-circle'></i></div>
            <div class="ms-3">
                <h6 class="mb-0 text-white">Berhasil!</h6>
                <div class="text-white">{{ session('success') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Instansi/Sekolah</th>
                        <th>Jurusan</th>
                        <th>Durasi Magang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($interns as $index => $intern)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0 font-14">{{ $intern->nama_lengkap }}</h6>
                                    <p class="mb-0 font-13 text-secondary">{{ $intern->nis_nim }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $intern->asal_instansi }}</td>
                        <td>{{ $intern->jurusan }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($intern->tanggal_masuk)->format('d M Y') }} <br> s/d <br>
                            {{ \Carbon\Carbon::parse($intern->tanggal_selesai)->format('d M Y') }}
                        </td>
                        <td>
                            @if($intern->status == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @elseif($intern->status == 'Selesai')
                                <span class="badge bg-secondary">Selesai</span>
                            @else
                                <span class="badge bg-danger">{{ $intern->status }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex order-actions">
                                <a href="{{ route('interns.edit', $intern->id) }}" class="text-warning bg-light-warning border-0 me-1" title="Edit Data"><i class='bx bxs-edit'></i></a>
                                
                                <form action="{{ route('interns.destroy', $intern->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $intern->nama_lengkap }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger bg-light-danger border-0" style="padding: 5px 10px; cursor: pointer;" title="Hapus Data">
                                        <i class='bx bxs-trash'></i>
                                    </button>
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
        // Mengubah tabel dengan ID 'example' menjadi DataTables fungsional
        $('#example').DataTable({
            language: {
                search: "Cari Data:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush