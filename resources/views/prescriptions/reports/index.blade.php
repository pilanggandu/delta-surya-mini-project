<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Resi {{ $prescription->id }}</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #001028;
        }

        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        header {
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #5D6975;
        }

        #company {
            float: left;
        }

        #company div {
            font-size: 11px;
        }

        #project {
            float: right;
            text-align: right;
        }

        h1 {
            text-align: center;
            margin: 10px 0 20px 0;
            font-size: 18px;
            color: #5D6975;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table th {
            border-bottom: 1px solid #5D6975;
            padding: 6px;
            text-align: left;
            font-size: 11px;
        }

        table td {
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }

        .right {
            text-align: right;
        }

        .total-row td {
            border-top: 2px solid #5D6975;
            font-weight: bold;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #5D6975;
        }
    </style>
</head>

<body>

    <header class="clearfix">
        <div id="company">
            <div style="font-weight:bold;font-size:14px">RUMAH SAKIT DELTA SURYA</div>
            <div>Instalasi Farmasi</div>
            <div>Sidoarjo</div>
        </div>

        <div id="project">
            <div><strong>No Resep:</strong> {{ $prescription->id }}</div>
            <div><strong>Tgl Periksa:</strong> {{ $prescription->encounter->encountered_at->format('d/m/Y H:i') }}</div>
            <div><strong>Tgl Bayar:</strong> {{ $prescription->served_at->format('d/m/Y H:i') }}</div>
        </div>
    </header>

    <h1>RESI PEMBAYARAN OBAT</h1>

    <div class="clearfix" style="margin-bottom:15px">
        <div id="company">
            <div><strong>Pasien:</strong> {{ $prescription->patient->name }}</div>
            <div><strong>Dokter:</strong> {{ $prescription->doctor->name }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Obat</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $r)
                <tr>
                    <td>{{ $r['name'] }}</td>
                    <td class="right">{{ $r['qty'] }}</td>
                    <td class="right">Rp {{ number_format($r['price'], 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="3" class="right">TOTAL</td>
                <td class="right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <footer>
        Resep ini telah diproses dan tidak dapat diubah kembali.
    </footer>

</body>

</html>
