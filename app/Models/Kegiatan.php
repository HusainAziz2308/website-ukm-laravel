<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    protected $fillable = ['ukm_id', 'judul', 'slug', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'lokasi'];
    public function ukm(): BelongsTo { return $this->belongsTo(Ukm::class); }
}
