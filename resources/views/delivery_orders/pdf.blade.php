<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan - #{{ $deliveryOrder->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0 0 0; color: #555; }
        table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        table.info-table td { padding: 10px; font-size: 15px; border-bottom: 1px solid #ddd; }
        table.info-table td.label { font-weight: bold; width: 150px; background-color: #f9f9f9; }
        .signature-area { width: 100%; margin-top: 80px; text-align: center; }
        .signature-area td { width: 33%; padding-top: 100px; }
        .line { border-top: 1px solid #000; margin: 0 30px; padding-top: 10px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>SURAT JALAN (DELIVERY ORDER)</h1>
        <p>PT. ADYA GROUP - SISTEM LOGISTIK TERPADU</p>
        <p>Nomor DO: <strong>#{{ str_pad($deliveryOrder->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Pengemudi</td>
            <td>: {{ $deliveryOrder->driver_name }}</td>
        </tr>
        <tr>
            <td class="label">Plat Kendaraan</td>
            <td>: <strong>{{ $deliveryOrder->truck_plate }}</strong></td>
        </tr>
        <tr>
            <td class="label">Kota Tujuan</td>
            <td>: {{ $deliveryOrder->destination }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Dikeluarkan</td>
            <td>: {{ $deliveryOrder->created_at->format('d F Y - H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Petugas Input</td>
            <td>: {{ $deliveryOrder->user->name ?? 'Admin Logistik' }}</td>
        </tr>
    </table>

    <table class="signature-area">
        <tr>
            <td><div class="line">Tanda Tangan Supir</div></td>
            <td><div class="line">Admin Logistik</div></td>
            <td><div class="line">Penerima Tujuan</div></td>
        </tr>
    </table>

</body>
</html>