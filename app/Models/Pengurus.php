<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use SoftDeletes;
    protected $fillable = ['ukm_id', 'periode_id', 'nama', 'nim', 'jabatan', 'foto_path', 'order'];

    public function ukm(): BelongsTo { return $this->belongsTo(Ukm::class); }
    public function periode(): BelongsTo { return $this->belongsTo(PeriodeKepengurusan::class); }
}
