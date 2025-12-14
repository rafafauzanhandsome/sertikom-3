<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tahun_ajar extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tahun_ajar',
        'kode_tahun_ajar',
    ];

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function kelasDetails()
    {
        return $this->hasMany(Kelas_detail::class);
    }
}
