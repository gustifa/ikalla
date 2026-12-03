<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angkatan extends Model
{
    protected $primaryKey = 'tahun';
    public $incrementing = false;
    protected $fillable = ['tahun', 'ketua_angkatan', 'keterangan'];

    public function alumnis()
    {
        return $this->hasMany(Alumni::class, 'tahun_angkatan', 'tahun');
    }
}