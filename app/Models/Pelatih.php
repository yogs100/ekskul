<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pelatih extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pelatihs';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'nohp',
        'alamat',
        'email',
        'password',
        'level_id',
        'created_at',
        'updated_at'
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function ekstrakurikuler()
    {
        return $this->hasMany(Ekstrakurikuler::class);
    }

    public function pendaftar()
    {
        return $this->hasMany(Pendaftar::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }
}
