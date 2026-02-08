<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Penilaian Magang</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 40px; color: #000; }
        .kop-surat { border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; position: relative; text-align: center; }
        .kop-surat img { width: 90px; position: absolute; left: 10px; top: 0; }
        .kop-surat h3 { margin: 0; font-size: 18px; font-weight: normal; }
        .kop-surat h2 { margin: 0; font-size: 22px; font-weight: bold; }
        .kop-surat p { margin: 0; font-size: 12px; font-style: italic; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: center; font-size: 14px; }
        th { background-color: #f0f0f0; }
        
        .ttd { float: right; margin-top: 50px; text-align: center; width: 250px; }
        
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body onload="window.print()">

    <button class="no-print" onclick="window.close()" style="margin-bottom: 20px; padding: 5px 15px; cursor: pointer;">Tutup Laporan</button>

    <div class="kop-surat">
        <img src="{{ asset('assets/images/logo-brebes.png') }}" alt="Logo">
        <h3>PEMERINTAH KABUPATEN BREBES</h3>
        <h2>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h2>
        <p>Jl. P. Diponegoro No. 141 Brebes, Jawa Tengah 52212</p>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="text-decoration: underline; margin-bottom: 5px;">LAPORAN HASIL PENILAIAN MAGANG</h3>
        <p>Periode: {{ date('Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Peserta</th>
                <th>Instansi / Sekolah</th>
                <th>Skor Akhir (SAW)</th>
                <th>Keputusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $index => $res)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: left; padding-left: 10px;">{{ $res['nama'] }}</td>
                <td>{{ $res['instansi'] }}</td>
                <td>{{ number_format($res['final_score'], 4) }}</td>
                <td>
                    @if($res['final_score'] >= 0.8) <b>Sangat Baik</b>
                    @elseif($res['final_score'] >= 0.6) Baik
                    @else Cukup @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="ttd">
        <p>Brebes, {{ date('d F Y') }}</p>
        <p>Kepala Dinas / Pembimbing Lapangan,</p>
        <br><br><br><br>
        <p style="text-decoration: underline; font-weight: bold;">( Nama Pejabat )</p>
        <p>NIP. ...........................</p>
    </div>

</body>
</html>