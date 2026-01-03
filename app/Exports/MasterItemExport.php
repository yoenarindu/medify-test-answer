<?php

namespace App\Exports;

use App\Models\MasterItem;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class MasterItemExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return MasterItem::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Nama Items',
            'Nama Supplier',
            'Harga Beli',
            'Laba (Untung)',
            'Harga Jual',
        ];
    }

    public function map($item): array
    {
        $laba = $item->harga_jual - $item->harga_beli;
        $kategori = Category::find($item->jenis);

        return [
            $item->id,
            $kategori->nama ?? '-',
            $item->nama,
            'Tidak Ada Data',
            $item->harga_beli,
            $laba,
            $item->harga_jual,
        ];
    }
}
