<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id','movie_id','hours','price'];
    //kalau foregion key nya ga sesuai harus di daftarkan dulu di setelah classs yang ada belongs To

    // casts : memastikan format data
    protected function casts() : array 
     {
        return [
            'hours' => 'array' //karena di migration sudah di ubah ke json
        ];
    }

    //schedule memegang posissi ke 2 panggil relasi dengan belongsTo
    //cinema pegang posisi 1 dan jenis (one) jadi gunakan tunggal
    //karena ini relasinya pakai yang kedua jadi belongsTo  
    public function cinema(){
        return $this->belongsTo(Cinema::class);
    }

    public function movie(){
        return $this->belongsTo(Movie::class);
    }
}
