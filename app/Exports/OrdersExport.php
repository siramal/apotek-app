<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Order::with('user')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name Kasir',
            'Daftar Obat',
            'Nama Pembeli',
            'Total Harga',
            'Waktu Pembelian'
        ];
    }

    public function map($order): array
    {
         $hasilFormat = '';
         foreach ($order->medicines as $key => $value) {
             $format = $key + 1 . ". " . $value['name'] . " (" . $value['qty'] . " pcs : Rp. " . number_format($value['total_price'], 0, ',', '.') . ")";
             $hasilFormat .= $format;
         }
         return [
             $order->id,
             $order->user->name,
             $hasilFormat,
             $order->name_costumer,
             "Rp. " . number_format($order->total_price, 0, ',', '.'),
             Carbon::parse($order->created_at)->locale('id')->isoFormat('dddd, D MMMM Y - H:mm:ss'),
         ];
    }
}
