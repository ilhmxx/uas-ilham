<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranOlimpiade extends Model
{
    protected $table = 'pendaftaran_olimpiades';

    protected $fillable = [
        'nama_lengkap',
        'asal_sekolah',
        'jenis_kelamin',
        'no_telepon',
        'email',
    ];
}
