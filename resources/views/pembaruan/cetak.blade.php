<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Riwayat Pembaruan Data - SIKEP PN Yogyakarta</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        body{font-family:"Times New Roman", Times, serif;font-size:11px;color:#111;margin:0;padding:5mm 15mm;box-sizing:border-box;}
        .kop{display:flex;align-items:center;gap:14px;border-bottom:3px double #111;padding-bottom:10px;margin-bottom:10px;}
        .kop img{width:72px;height:72px;object-fit:contain;}
        .kop-text{flex:1;text-align:center;}
        .kop-text .l1{font-size:13px;font-weight:700;letter-spacing:.3px;}
        .kop-text .l2{font-size:16px;font-weight:700;letter-spacing:.4px;}
        .kop-text .l3{font-size:12px;font-weight:700;}
        .kop-text .l4{font-size:10px;font-style:italic;margin-top:2px;}
        .judul{text-align:center;margin:10px 0 8px 0;}
        .judul h2{margin:0;font-size:13px;text-decoration:underline;text-transform:uppercase;}
        .judul .sub{font-size:10px;margin-top:3px;color:#333;}
        .meta{margin-bottom:10px;font-size:10px;}
        .meta table{border:none;width:auto;}
        .meta td{border:none;padding:1px 6px 1px 0;vertical-align:top;}
        table.data{width:100%;border-collapse:collapse;font-size:9.5px;}
        table.data th, table.data td{border:1px solid #444;padding:4px 5px;vertical-align:top;}
        table.data th{background:#eef2f7;font-size:9.5px;text-align:center;}
        .aksi-tambah{color:#0a7a4a;font-weight:700;}
        .aksi-ubah{color:#b45309;font-weight:700;}
        .aksi-hapus{color:#b91c1c;font-weight:700;}
        .ttd{margin-top:18px;width:260px;float:right;text-align:center;font-size:11px;}
        .ttd .space{height:60px;}
        .no-print{margin:12px 0;}
        .btn{display:inline-block;padding:8px 14px;border:1px solid #1B2F4B;background:#1B2F4B;color:#fff;border-radius:4px;cursor:pointer;text-decoration:none;font-size:12px;font-family:Arial,sans-serif;}
        .btn.outline{background:#fff;color:#1B2F4B;}
        @media print {
            .no-print{display:none!important;}
            body{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <a class="btn outline" href="{{ route('pembaruan.index', request()->query()) }}">Kembali</a>
        <span style="margin-left:10px;color:#666;font-size:11px;font-family:Arial,sans-serif;">Pilih ukuran kertas A4, orientasi Portrait, lalu "Save as PDF".</span>
    </div>

    <div class="kop">
        <img src="{{ asset('images/logo-ma.svg') }}" alt="Logo Mahkamah Agung">
        <div class="kop-text">
            <div class="l1">MAHKAMAH AGUNG REPUBLIK INDONESIA</div>
            <div class="l2">PENGADILAN NEGERI YOGYAKARTA</div>
            <div class="l3">SISTEM INFORMASI KEPEGAWAIAN (SIKEP)</div>
            <div class="l4">Dokumen audit trail pembaruan data kepegawaian</div>
        </div>
        <div style="width:72px;"></div>
    </div>

    <div class="judul">
        <h2>Laporan Riwayat Pembaruan Data Kepegawaian</h2>
        <div class="sub">Audit Trail Aktivitas Tambah / Ubah / Hapus Data Modul</div>
    </div>

    <div class="meta">
        <table>
            <tr><td>Instansi</td><td>:</td><td>Pengadilan Negeri Yogyakarta</td></tr>
            <tr><td>Waktu Cetak</td><td>:</td><td>{{ now()->format('d/m/Y H:i:s') }}</td></tr>
            <tr><td>Total Aktivitas</td><td>:</td><td>{{ $rows->count() }}</td></tr>
            @if(request('modul'))<tr><td>Filter Modul</td><td>:</td><td>{{ request('modul') }}</td></tr>@endif
            @if(request('aksi'))<tr><td>Filter Aksi</td><td>:</td><td>{{ request('aksi') }}</td></tr>@endif
            @if(request('q'))<tr><td>Filter Pencarian</td><td>:</td><td>{{ request('q') }}</td></tr>@endif
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:28px;">No</th>
                <th style="width:90px;">Waktu</th>
                <th style="width:120px;">Pegawai</th>
                <th style="width:95px;">Modul</th>
                <th style="width:50px;">Aksi</th>
                <th>Nilai Lama (Atribut Diubah)</th>
                <th>Nilai Baru (Atribut Diubah)</th>
                <th style="width:80px;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $r)
                @php $cls = $r->aksi==='Tambah'?'aksi-tambah':($r->aksi==='Hapus'?'aksi-hapus':'aksi-ubah'); @endphp
                <tr>
                    <td style="text-align:center;">{{ $i+1 }}</td>
                    <td>{{ $r->created_at ? \Carbon\Carbon::parse($r->created_at)->format('d/m/Y H:i:s') : '-' }}</td>
                    <td>{{ $r->pegawai_nama ?: '-' }}<br><span style="color:#555;">ID: {{ $r->pegawai_id ?: '-' }}</span></td>
                    <td>{{ $r->modul ?: '-' }}</td>
                    <td class="{{ $cls }}" style="text-align:center;">{{ $r->aksi ?: '-' }}</td>
                    <td style="white-space:pre-line;">{{ $r->ringkas_lama ?: '-' }}</td>
                    <td style="white-space:pre-line;">{{ $r->ringkas_baru ?: '-' }}</td>
                    <td>{{ $r->petugas ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;color:#666;padding:14px;">Belum ada riwayat aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        <div>Yogyakarta, {{ now()->translatedFormat('d F Y') }}</div>
        <div>Petugas/Administrator</div>
        <div class="space"></div>
        <div style="font-weight:700;text-decoration:underline;">________________________</div>
    </div>
</body>
</html>
