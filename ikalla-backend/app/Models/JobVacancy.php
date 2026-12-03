<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'job_vacancies';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'alumni_id',
        'judul_pekerjaan',
        'nama_perusahaan',
        'lokasi',
        'tipe_pekerjaan',
        'deskripsi',
        'kontak_lamaran',
        'batas_lamaran',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}