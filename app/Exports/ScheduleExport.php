<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        // Urutkan dari ID terbaru
        return Schedule::orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Bioskop',
            'Film',
            'Harga',
            'Jam Tayang',
        ];
    }

    public function map($schedule): array
    {
        return [
            ++$this->key,
            $schedule->cinema->name,
            $schedule->movie->title,
            "Rp." . number_format($schedule->price, 0, ',', '.'),
            // Pastikan hours ada isinya, kalau null jangan error
            is_array($schedule->hours) ? implode(', ', $schedule->hours) : '-',
        ];
    }
}
