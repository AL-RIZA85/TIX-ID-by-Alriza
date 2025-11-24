<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;

class Cinema extends Model
{
    //
    use softDeletes;
    //mendaftarkan column yang akan diisi oleh pengguna (cplumn migration selain id dan timestamps)

    protected $fillable = ['name','location'];

    //karena cinema oegang pposisi pertama( one to many : cinema dan schedules)
    //mendaftarkab jenis relasinya
    //nama relasi tunggal / jamak tergantung jenisnya .schedule(many) jamak

    public function schedules()
    {
        //one to one :hashOn    e
        //onr to msny : hashMany
        return $this->hasMany(Schedule::class);
    }


}
