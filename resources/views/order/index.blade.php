@extends('layouts.layout')

@section('content')
    
    <div class="container mt-3">
        <h1 class="text-center">Daftar Pembelian</h1>
        <div class="d-flex justify-content-between">
            <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Tambah Pembelian</a>
        </div>
        {{-- <form action="{{ route('orders.index') }}" method="GET">
            <div class="d-flex mb-3">
                <input type="date"name="search_receipt" class="form-control" placeholder="Cari tanggal pembelian...">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-magnifying-glass" ></i> Cari</button>
                <button type="" class="btn btn-danger"><i class="fa-solid fa-broom"></i>Clear</button>
            </div>
        </form> --}}
        <form action="{{ route('orders.index') }}" method="GET">
            <div class="input-group mb-3">
                <input type="date" name="search_receipt" class="form-control" placeholder="Cari tanggal pembelian...">
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>
                <a href="{{ route('orders.index') }}" class="btn btn-danger">
                    <i class="fa-solid fa-broom"></i> Clear
                </a>
            </div>
        </form>
        
        <div class="d-flex justify-content-left">
        </div>
        <br>
        <table class="table table-bordered table-stripped">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Nama Pembeli</th>
                    <th class="text-center">Obat</th>
                    <th class="text-center">Total Bayar</th>
                    <th class="text-center">Nama Kasir</th>
                    <th class="text-center">Waktu</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1
                @endphp
                
               @foreach ($orders as $item)
               <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $item['name_costumer'] }}</td>
                <td>
                    
                    {{-- karena column medicines pada table orders bertipe json yang diubah formatnya menjadi array, maka dari itu untuk mengakses/menampilkan item nya perlu melaukakn looping --}}
                    @foreach ($item['medicines'] as $medicine)
                    <ol>
                        <li>
                            {{-- mengakses key array assec dari tiap item array value column medicines --}}
                            {{ $medicine['name'] }} ({{number_format($medicine['price'], 0, ',', '.')}}): Rp. {{number_format($medicine['total_price'], 0, ',', '.')}} <small>qty : {{ $medicine['qty'] }}</small>
                        </li>
                    </ol>
                    @endforeach
                </td>
                <td>Rp. {{ number_format($item['total_price'], 0, ',', '.') }}</td>
                {{-- karena nama kasir terdapat pada table user, dan relasi antara order dan user telas didefinisikan pada function relasi bernama user, maka untuk mengakses column pada table users melalui relasi antara keduanya dapat dilakukan dengan $var ['namaFunctionRelasi'] ['columnDariTableLainnya'] --}}
                <td>{{ $item['user']['name'] }}</td>
                <td>{{ $item['created_at']->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y H:i:s') }} WIB</td>
                <td>
                    <a href="{{route('orders.print.pdf', $item['id'])}}" class="btn btn-secondary"> Download Setruk</a>
                </td>
               </tr>
            @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            {{-- jika data ada atau >0 --}}
            @if ($orders->count() )
                
            {{-- links() : memunculkan button pagination --}}
            {{-- {{ $orders->links() }}  --}}
            @endif

        </div>
    </div>
    
@endsection
