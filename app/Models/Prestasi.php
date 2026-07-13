<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Prestasi extends Model
{
    protected $fillable = ['ukm_id', 'judul', 'tingkat', 'tahun', 'deskripsi', 'foto_path'];
    public function ukm(): BelongsTo { return $this->belongsTo(Ukm::class); }
}
