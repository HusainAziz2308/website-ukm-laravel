<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendaftaran extends Model
{
    use SoftDeletes;
    protected $fillable = ['ukm_id', 'nama', 'nim', 'fakultas', 'prodi', 'no_whatsapp', 'alasan_bergabung', 'status'];
}
