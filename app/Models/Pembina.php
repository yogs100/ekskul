<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pembina extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pembinas';

    protected $fillable = [
        'nip',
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
}
