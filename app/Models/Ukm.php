<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ukm extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    // Relasi: Satu UKM punya banyak pengurus
    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class);
    }

    // Relasi: Satu UKM punya banyak berita
    public function beritas(): HasMany
    {
        return $this->hasMany(Berita::class);
    }

    // Relasi: Satu UKM punya banyak periode
    public function periodes(): HasMany
    {
        return $this->hasMany(PeriodeKepengurusan::class);
    }
}
