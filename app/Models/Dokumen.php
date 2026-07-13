<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = ['ukm_id', 'judul', 'file_path', 'tipe'];
}
