<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice</title>
    <link rel="stylesheet" href="{{ asset('css/pdf.css') }}">
</head>
<body>
    <div class="row" style="background-color: #739efa; padding: 12px 0px; color: white;">
        <div class="row" style="background-color: #697da3; min-height: 200px; padding: 16px;">
            <div class="row">
                <div class="col-6">
                    <img src="./images/tif-logo.png" alt="logo" style="width: 25%;">
                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="col-12" style="text-align: right;">
                            <h1 style="margin: 0;">INVOICE</h1>
                        </div>
                    </div>
                    <div class="row" style="text-align: right;">
                        <div class="col-12">INV-{{ $invoice->id }}</div>
                    </div>
                </div>
            </div>
            <div class="row"><div class="col-12"><h4>Rincian Kontak</h4></div></div>
            <div class="row" style="font-size: 10px;">
                <div class="col-2">
                    <span style="margin-bottom: 4px; font-weight: bold; display: block;">PHONE</span>
                    08997087530 (Mobile)
                </div>
                <div class="col-2">
                    <span style="margin-bottom: 4px; display: block; font-weight: bold;">EMAIL</span>
                    febria265@gmail.com
                </div>
                <div class="col-2">
                    <span style="margin-bottom: 4px; display: block; font-weight: bold;">ADDRESS</span>
                    Jl. RE. Martadinata No25 Ciputat, Tanggerang Selatan
                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="col-12" style="text-align: right;">
                            <span style="display: block; margin-bottom: 2px; font-weight: bold;">Tanggal</span>
                            <span style="display: block; margin-bottom: 8px;">{{ $invoice->format_created_at }}</span>
                            <span style="display: block; margin-bottom: 2px; font-weight: bold;">Jatuh Tempo</span>
                            <span style="display: block;">{{ $invoice->format_due_dates }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="padding: 12px 24px;">
        <div class="col-6">
            <span style="display: block; font-weight: bold;">KEPADA:</span>
            <span style="display: block; font-weight: bold; margin-bottom: 6px;">{{ $invoice->user->name }}</span>
            <span style="display: block; font-size: 12px;">
                ALamat:	 {{ $invoice->user->address }}
            </span>
        </div>
        <div class="col-6">
            <span style="display: block; text-align: right; margin-bottom: 8px; font-size: 14px; font-weight: bold;">{{ $invoice->name }}</span>
            <span style="display: block; text-align: right; margin-bottom: 8px; font-size: 14px; font-weight: bold;">JUMLAH YANG HARUS DIBAYAR</span>
            <span style="display: block; text-align: right; font-size: 24px; font-weight: bold;">{{ $invoice->format_amount }}</span>
        </div>
    </div>
    <div class="row" style="padding: 12px 24px;">
        <div class="col-12">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Nama</th>
                        <th style="width: 80px;">Jumlah</th>
                        <th style="width: 200px;">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                    <tr>
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td style="text-align: center;">{{ $item->qty }}</td>
                        <td style="text-align: right">Rp. {{ $item->price }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
    <footer>
        <div class="row" style="padding: 12px 24px;">
            <div class="col-4">
                <span style="display: block; margin-bottom: 4px; font-weight: bold;">Metode Pembayaran</span>
                <span style="display: block;">
                    Atas Nama: Febrianto<br/>
                    BANK: BSI<br/>
                    No. Rek: 1044931156
                </span>
            </div>
            <div class="col-4" style="text-align: center;">
                <span style="display: block;">
                    Email: febria265@gmail.com 
                </span>
            </div>
            <div class="col-4">
                <span style="display: block; background-color: #697da3; color: white; font-weight: bold; text-align: center; padding: 18px;">Total : {{ $invoice->format_amount }}</span>
            </div>
        </div>
        <div class="row" style="padding: 12px 24px;">
            <div class="col-4">
                <img src="./images/febri-ttd.png" alt="ttd" width="35%">
                <br/>
                FEBRIANTO<br/>
                Administration & Ceo TIF
            </div>
            <div class="col-4" style="text-align: center;">
                @if ($invoice->status == 'paid')
                    <h1 style="text-transform: uppercase; color: green;">{{ $invoice->status }}</h1>
                @else
                    <h1 style="text-transform: uppercase;">{{ $invoice->status }}</h1>
                @endif
            </div>
            <div class="col-4" style="text-align: center;">
                <h4>TERIMA KASIH</h4>
            </div>
        </div>
    </footer>
</body>
</html>