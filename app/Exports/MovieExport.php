<?php
//SEMUA INI UNTUK EXPORT DATA KE EXCEL
namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
//proses manipulasi tanggal dan waktu
use Carbon\Carbon;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0; // untuk nomor urut
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan ke excell
        return Movie::orderBy('created_at', 'DESC')->get();
    }

    //menentukan th 
    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Durasi',
            'Genre',
            'Sutradara',
            'Usia Minimal',
            'Poster',
            'Sinopsis',
            'Status Aktif',
        ];
    }

    //menentukan td
    public function map($movie): array
    {
        return [
            //menambahkan key
            ++$this->key,
            $movie->title,
            //Format ("H") mengambil jam dr durasi
            //Format ("i") mengambil menit dr durasi
            Carbon::parse($movie->duration)->format("H")." jam" .  Carbon::parse($movie->duration)->format("i")." menit",
            $movie->genre,
            $movie->director,
            $movie->age_rating."+",
            //Poster berupa URL -> asset()
            asset("storage")."/".$movie->poster,
            $movie->description,
            //Jika actived 1 munculkan "Aktif", selain itu "Tidak Aktif"
            $movie->actived == 1 ? "Aktif" : "Non-Aktif"
        ];
    }
}
 