<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class PromoExport implements FromCollection, WithMapping, WithHeadings
{
    private $key = 0 ;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::orderBy("created_at", "DESC")->get();
    }

    public function headings(): array
    {
        return [ "NO","KODE PROMO","TOTAL POTONGAN"];
    }

    public function map($promo): array
    {

        if ($promo->type === 'percent') {
            $discount = $promo->discount . '%';
        } else {
            $discount = 'Rp ' . number_format($promo->discount, 0, ',', '.');
        }

        return [
            ++$this->key ,
            $promo->promo_code,
            // $promo->discount,
            $discount
        ];
    }
}
