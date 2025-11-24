<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    //
    use SoftDeletes;

    protected $fillable =['cinema_id','movie_id','hours','price'];

    //schedule oegang posisi kedua , panggil relasi dengan belongsto
    //cinema pegan posisi pertama dan jenis (one) jd gunakan tunggal

protected $casts = [
    'hours' => 'array',
];


public function cinema() {
    return $this->belongsTo(Cinema::class);
}

public function movie() {
    return $this->belongsTo(Movie::class);
}
}
