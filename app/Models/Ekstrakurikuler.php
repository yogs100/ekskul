<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikulers';

    protected $fillable = [
        'ekstrakurikuler',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'pelatih_id',
        'petugas_piket',
        'created_at',
        'updated_at'
    ];

    public function pendaftar()
    {
        return $this->hasMany(Pendaftar::class);
    }

    public function pelatih()
    {
        return $this->belongsTo(Pelatih::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }
}
