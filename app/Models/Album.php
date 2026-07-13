<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    protected $fillable = ['ukm_id', 'judul', 'slug', 'deskripsi', 'cover_path'];

    public function ukm(): BelongsTo { return $this->belongsTo(Ukm::class); }
    public function mediaItems(): HasMany { return $this->hasMany(MediaItem::class); }
}
