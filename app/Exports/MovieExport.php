<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;



//proses manipulasi tgl dan waktu
class MovieExport implements FromCollection, WithHeadings,WithMapping
{
    private $key =0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menambahkan data yg akan di muncul di excel
        return Movie::orderBy('created_at','DESC')->get();
    }

    //menentukan th
    public function headings(): array
    {
        return ["NO","Judul","Durasi","Genre","Sutradara","Usia Minimal","Poster","Sinopsis","Status Aktif"];
    }

    //menentukan td
    public function map($movie): array
    {
        return [
            ++$this->key,
            $movie->title,
            //format('h1 :mengambil jam dari duration1)

            Carbon::parse($movie->duration)->format("H")."Jam". Carbon::parse
            ($movie->duration)->format("1")."menit",
            $movie->genre,
            $movie->director,
            $movie->age_rating."+",
            asset("storage") . "/" . $movie->poster,
            $movie->description,

            $movie->actived == 1? 'aktif': 'Non aktif'

        ];
    }
}
