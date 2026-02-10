<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti Pembelian</title>
    <style>
        #back-wrap {
            margin: 30px auto 0 auto;
            width: 500px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-back {
            width: fit-content;
            padding: 8px 15px;
            color: #fff;
            background: #0066ff;
            border-radius: 5px;
            text-decoration: none;
        }

        #receipt {
            box-shadow: 5px 10px 15px rgba(0, 0, 0, 0.5);
            padding: 20px;
            margin: 30px auto 0 auto;
            width: 500px;
            background: #fff;
        }

        h2 {
            font-size: .9rem;
        }

        p {
            font-size: .9rem;
            color: #666;
            line-height: 1.2rem;
        }

        #top {
            margin-top: 25px;
        }

        #top .info {
            text-align: left;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 5px 0 5px 15px;
            border: 1px solid #eee;
        }

        .tabletitle {
            font-size: .5rem;
            background: #eee;
        }

        .service {
            border-bottom: 1px solid #eee;
        }

        .itemtext {
            font-size: .7rem;
        }

        #legalcopy {
            margin-top: 15px;
        }

        .btn-print {
            float: right;
            color: #0066ff;
        }
    </style>
</head>
<body>
    <div id="back-wrap">
        <a href="{{ route('orders.index')}}" class="btn-back">Kembali</a>
    </div>
    <div id="receipt">
        <a href="{{route('orders.print.pdf', $order['id'])}}" class="btn-print">Cetak (.pdf)</a>
            <center id="top">
                <div class="info">
                    <h2>Apotek Jaya Abadi</h2>
                </div>
            </center>
            <div id="mid">
                <div class="info">
                    <p>
                        Alamat : Jl. Jaya Abadi, Bogor Timur, Jawa Barat
                        Email : apotekjayaabadi@gmail.com
                        Phone : 08123456789
                    </p>
                </div>
            </div>
            <div class="bot">
                <div id="table">
                    <table>
                        <tr class="tabletible">
                            <td class="item">
                                <h2>Obat</h2>
                            </td>
                            <td class="item">
                                <h2>Jumlah</h2>
                            </td>
                            <td class="rate">
                                <h2>Harga</h2>
                            </td>
                        </tr>

                        @foreach ($order['medicines'] as $medicine)
                        <tr class="service">
                            <td class="tableitem">
                                <p class="itemtext">{{ $medicine['name'] }}</p>
                            </td>
                            <td class="tableitem">
                                <p class="itemtext">{{ $medicine['qty'] }}</p>
                            </td>
                            <td class="tableitem">
                                <p class="itemtext">Rp. {{ number_format($medicine['price'], 0, ',', '.') }}</p>
                            </td>
                        </tr>
                        @endforeach

                        <tr class="tabletitle">
                            <td></td>
                            <td class="rate">
                                <h2>PPN (10%)</h2>
                            </td>

                            @php
                                $ppn = $order['total_price'] * 0.1;
                            @endphp

                            <td class="payment">
                                <h2>Rp. {{ number_format($ppn, 0, ',', '.') }}</h2>
                            </td>
                        </tr>

                        <tr class="tabletitle">
                            <td></td>
                            <td class="rate">
                                <h2>Total Harga</h2>
                            </td>
                            <td class="payment">
                                <h2>Rp. {{ number_format($order['total_price'] + $ppn, 0, ',', '.') }}</h2>
                            </td>
                        </tr>
                    </table>
                </div>
                <div id="legalcopy">
                    <p class="legal"><strong>Terima Kasih atas pembelian Anda!</strong> Lorem ipsum dolor sit amet consectetur adipisicing elit. Vel fugiat quam et, nemo repellat saepe soluta cupiditate tenetur modi quia!
                    </p>
                </div>
            </div>
    </div>
</body>
</html>