<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrderExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Order::with('user')->get();
    }
    public function headings(): array
    {
        return [
            "#",
            "Nama",
            "Harga",
            "Jenis",
            "deskripsi",
            "Tanggal pengeluaran",
        ];
    }
    public function map($order): array
    {
        $daftarObat="";
        foreach ($order->medicines as $key => $value) {
            $daftarObat .= $key+1 .".". $value['name_medicines'] . " : " . $value['qty'] . " (pcs) Rp. " . number_format($value['sub_price'], 0,',','.');
        }
        return [
          $order->id,
          $order->user->name,
          $daftarObat,
          $order->name_customer,
          "Rp. " . number_format($order->total_price, 0, ',','.'),
          \Carbon\Carbon::parse($order->created_at)->format('d M Y H:i')
        ];
    }

}
