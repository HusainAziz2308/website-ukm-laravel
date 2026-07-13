<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Berita extends Model
{
    use SoftDeletes;
    protected $fillable = ['ukm_id', 'user_id', 'judul', 'slug', 'konten', 'thumbnail_path', 'is_published'];

    public function ukm(): BelongsTo { return $this->belongsTo(Ukm::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
