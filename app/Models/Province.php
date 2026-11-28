<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Province extends Model
{
    use HasPublicUuid;

    protected $fillable = ['code', 'name'];

    protected $hidden = ['id'];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    // Semua kecamatan di provinsi ini (lewat kota)
    public function districts(): HasManyThrough
    {
        return $this->hasManyThrough(District::class, City::class);
    }
}