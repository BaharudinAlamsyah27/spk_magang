<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai Magang - {{ $targetData['nama'] }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 40px; color: #000; }
        .kop-surat { border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 30px; position: relative; text-align: center; }
        
        /* Ganti .png jadi .jpg agar bersih */
        .kop-surat img { width: 90px; position: absolute; left: 10px; top: 0; }
        
        .kop-surat h3 { margin: 0; font-size: 18px; font-weight: normal; }
        .kop-surat h2 { margin: 0; font-size: 22px; font-weight: bold; }
        .kop-surat p { margin: 0; font-size: 12px; font-style: italic; }

        .content { margin-top: 30px; line-height: 1.6; }
        .bio-table { width: 100%; margin-bottom: 20px; }
        .bio-table td { padding: 5px; vertical-align: top; }
        
        .nilai-box { border: 1px solid black; padding: 20px; text-align: center; margin: 20px 0; }
        .nilai-besar { font-size: 32px; font-weight: bold; }

        .ttd { float: right; margin-top: 50px; text-align: center; width: 250px; }
        
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body onload="window.print()">

    <button class="no-print" onclick="window.close()" style="margin-bottom: 20px;">Tutup</button>

    <div class="kop-surat">
        <img src="{{ asset('assets/images/logo-brebes.png') }}" alt="Logo"> <h3>PEMERINTAH KABUPATEN BREBES</h3>
        <h2>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h2>
        <p>Jl. P. Diponegoro No. 141 Brebes, Jawa Tengah 52212</p>
    </div>

    <div style="text-align: center; margin-bottom: 30px;">
        <h3 style="text-decoration: underline;">SURAT KETERANGAN HASIL MAGANG</h3>
    </div>

    <div class="content">
        <p>Berdasarkan hasil penilaian kinerja menggunakan metode <i>Simple Additive Weighting</i> (SAW) dengan pembobotan ROC, menerangkan bahwa:</p>

        <table class="bio-table">
            <tr>
                <td width="150">Nama Lengkap</td>
                <td width="10">:</td>
                <td><strong>{{ $targetData['nama'] }}</strong></td>
            </tr>
            <tr>
                <td>Asal Instansi</td>
                <td>:</td>
                <td>{{ $targetData['instansi'] }}</td>
            </tr>
            <tr>
                <td>Tahun Magang</td>
                <td>:</td>
                <td>{{ date('Y') }}</td>
            </tr>
        </table>

        <p>Telah menyelesaikan kegiatan magang dengan hasil penilaian sebagai berikut:</p>

        <div class="nilai-box">
            <p>SKOR AKHIR</p>
            <div class="nilai-besar">{{ number_format($targetData['final_score'], 4) }}</div>
            <p>
                Predikat: 
                @if($targetData['final_score'] >= 0.8) <b>SANGAT BAIK</b>
                @elseif($targetData['final_score'] >= 0.6) <b>BAIK</b>
                @else <b>CUKUP</b> @endif
            </p>
            <p style="font-size: 14px; margin-top: 10px;">(Peringkat {{ $targetData['rank'] }} dari seluruh peserta)</p>
        </div>
    </div>

    <div class="ttd">
        <p>Brebes, {{ date('d F Y') }}</p>
        <p>Kepala Dinas / Pembimbing,</p>
        <br><br><br><br>
        <p style="text-decoration: underline; font-weight: bold;">( Nama Pejabat )</p>
        <p>NIP. ...........................</p>
    </div>

</body>
</html>