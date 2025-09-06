<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotaekstrakurikulers';

    protected $fillable = [
        'nis',
        'ekstrakurikuler_id',
        'created_at',
        'updated_at',
    ];
}
