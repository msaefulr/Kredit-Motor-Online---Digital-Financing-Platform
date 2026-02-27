<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice Angsuran</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; }
        .box { margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; }
        .table td, .table th { border: 1px solid #ccc; padding: 8px; }
        .right { text-align: right; }
    </style>
</head>
<body>

<div class="header">
    <h2>INVOICE PEMBAYARAN ANGSURAN</h2>
    <p>No Invoice: <b>{{ $invoiceNumber }}</b></p>
</div>

<div class="box">
    <strong>Pelanggan:</strong><br>
    {{ $angsuran->kredit->pengajuanKredit->pelanggan->nama_pelanggan }}<br>
    {{ $angsuran->kredit->pengajuanKredit->pelanggan->email }}
</div>

<table class="table">
    <tr>
        <th>Motor</th>
        <td>{{ $angsuran->kredit->pengajuanKredit->motor->nama_motor }}</td>
    </tr>
    <tr>
        <th>Angsuran Ke</th>
        <td>{{ $angsuran->angsuran_ke }}</td>
    </tr>
    <tr>
        <th>Tanggal Bayar</th>
        <td>{{ $angsuran->tgl_bayar ?? '-' }}</td>
    </tr>
    <tr>
        <th>Total Bayar</th>
        <td>Rp {{ number_format($angsuran->total_bayar, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ $angsuran->status_angsuran }}</td>
    </tr>
</table>

<p style="margin-top:40px;">Terima kasih atas pembayaran Anda.</p>

</body>
</html>