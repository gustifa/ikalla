<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasUlids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 'nomor_anggota', 'nama_lengkap', 'tahun_angkatan',
        'konsentrasi_jurusan', 'no_hp', 'email', 'pekerjaan',
        'instansi_perusahaan', 'alamat_domisili', 'kota_domisili',
        'foto', 'status_verifikasi',
    ];

    protected $appends = ['foto_url'];

    protected static function booted()
    {
        static::creating(function ($alumni) {
            if (empty($alumni->nomor_anggota)) {
                $count = self::where('tahun_angkatan', $alumni->tahun_angkatan)->count() + 1;
                $alumni->nomor_anggota = sprintf('IKALLA-%s-%04d', $alumni->tahun_angkatan, $count);
            }
        });
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_lengkap) . '&background=0D8ABC&color=fff';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function angkatan()
    {
        return $this->belongsTo(Angkatan::class, 'tahun_angkatan', 'tahun');
    }
}