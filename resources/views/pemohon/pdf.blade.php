<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Antrian</title>
    <style>
        body{ font-family: sans-serif; }
        .box{ border:1px solid #000; padding:20px; }
        h2{text-align:center;}
    </style>
</head>
<body>

<div class="box">
    <h2>BUKTI ANTRIAN PENYERAHAN PROPOSAL</h2>

    <p><strong>Nomor Antrian:</strong> {{ $antrian->nomor_antrian }}</p>
    <p><strong>Nama:</strong> {{ $antrian->pemohon->nama_pemohon }}</p>
    <p><strong>Jenis Proposal:</strong> {{ $antrian->jenis_proposal }}</p>
    <p><strong>Tanggal Penyerahan:</strong>
        {{ \Carbon\Carbon::parse($antrian->tanggal_penyerahan)->format('d/m/Y') }}
    </p>
    <p><strong>Status:</strong> {{ ucfirst($antrian->status) }}</p>

    <hr>
    <small>Dicetak melalui Sistem Antrian Berbasis Web</small>
</div>

</body>
</html>
