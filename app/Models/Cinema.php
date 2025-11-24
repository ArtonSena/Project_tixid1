<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mendaftarkan softDeletes
    use Softdeletes;

    //mendaftarkan colum yang akan di isi oleh pengguna (colum migration selain id dan timestamps)
    protected $fillable = ['name','location'];

    //karena cinema memegang posisi 1 ke banyak (one to many) terhadap schedule
    //mendaftarkan jenis relasi
    //nama relasi tunggal/jamak sesuai dengan jenisnya. schejule (many) jamak
    public function schedules(){
        //one to many : hasOne
        //one to many : hasMany
        return $this->hasMany(Schedule::class);
    }
}
