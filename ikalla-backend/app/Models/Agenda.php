<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory, HasUlids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'judul_acara',
        'deskripsi',
        'waktu_mulai',
        'lokasi',
        'link_pendaftaran',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
    ];
}