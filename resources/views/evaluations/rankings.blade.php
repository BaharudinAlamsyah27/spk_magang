@extends('layouts.admin')

@section('content')
<link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Hasil Akhir</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active">Perankingan SAW</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card border-top border-0 border-4 border-success">
    <div class="card-body">
        <div class="d-flex align-items-center mb-3">
            <div>
                <h5 class="mb-0 text-success">Peringkat Peserta Magang</h5>
                <p class="mb-0 font-13 text-secondary">Diurutkan berdasarkan skor tertinggi (Metode SAW + ROC)</p>
            </div>
            <div class="ms-auto">
                <a href="{{ route('rankings.print') }}" target="_blank" class="btn btn-outline-dark btn-sm"><i class='bx bx-printer'></i> Cetak Laporan Resmi</a>
            </div>
        </div>
        
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered table-hover" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th width="5%" class="text-center align-middle">Rank</th>
                        <th class="align-middle">Nama Peserta</th>
                        @foreach($criterias as $c)
                            <th class="text-center font-12 align-middle" title="{{ $c->nama_kriteria }}">
                                {{ substr($c->nama_kriteria, 0, 10) }}..<br>
                                <span class="badge bg-secondary">{{ number_format($c->bobot, 4) }}</span>
                            </th>
                        @endforeach
                        <th class="text-center bg-success align-middle">Skor Akhir (V)</th>
                        <th class="text-center align-middle">Keputusan</th>
                        <th class="text-center align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $res)
                    <tr>
                        <td class="text-center align-middle">
                            @if($index == 0) <i class='bx bxs-trophy text-warning font-20'></i> 1
                            @elseif($index == 1) <i class='bx bxs-trophy text-secondary font-20'></i> 2
                            @elseif($index == 2) <i class='bx bxs-trophy text-danger font-20'></i> 3
                            @else {{ $index + 1 }}
                            @endif
                        </td>

                        <td class="align-middle">
                            <h6 class="mb-0 text-dark font-weight-bold">{{ $res['nama'] }}</h6>
                            <small class="text-muted">{{ $res['instansi'] }}</small>
                        </td>
                        
                        @if(isset($res['r_values']))
                            @foreach($res['r_values'] as $r)
                                <td class="text-center align-middle text-secondary">{{ number_format($r, 4) }}</td>
                            @endforeach
                        @else
                            <td colspan="{{ count($criterias) }}" class="text-center text-danger">Data R Error</td>
                        @endif

                        <td class="text-center align-middle bg-light-success text-success fw-bold font-18">
                            {{ number_format($res['final_score'], 4) }}
                        </td>

                        <td class="text-center align-middle">
                            @if($res['final_score'] >= 0.8)
                                <span class="badge bg-success">Sangat Baik</span>
                            @elseif($res['final_score'] >= 0.6)
                                <span class="badge bg-primary">Baik</span>
                            @else
                                <span class="badge bg-warning text-dark">Cukup</span>
                            @endif
                        </td>

                        <td class="text-center align-middle">
                            <a href="{{ route('rankings.print_individual', $res['id']) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Transkrip">
                                <i class='bx bx-printer'></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3 card bg-light border-0">
            <div class="card-body py-2">
                <small class="text-muted d-block mb-1">
                    <i class='bx bx-info-circle me-1'></i> <b>Keterangan:</b>
                </small>
                <small class="text-muted">
                    <ul class="mb-0 ps-3">
                        <li>Angka desimal di kolom kriteria adalah <b>Nilai Normalisasi (R)</b>.</li>
                        <li>Angka dalam badge abu-abu di header adalah <b>Bobot ROC (W)</b>.</li>
                        <li>Skor Akhir (V) dihitung dari rumus: <code>V = Σ (W * R)</code>.</li>
                    </ul>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Mengubah tabel hasil perankingan menjadi DataTables fungsional
        $('#example').DataTable({
            "ordering": false, // WAJIB FALSE: Agar urutan peringkat murni hasil hitung SAW tidak diacak-acak oleh plugin
            language: {
                search: "Cari Hasil Ranking:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data ranking tidak ditemukan",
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