<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'siswas';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    // protected $primaryKey = 'nis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'password',
        'email',
        'nohp',
        'kelas',
        'alamat',
        'level_id',
    ];

    // public $incrementing = false;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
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
