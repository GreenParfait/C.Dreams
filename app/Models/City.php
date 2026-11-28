<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasPublicUuid;

    protected $fillable = ['province_id', 'code', 'type', 'name'];

    protected $hidden = ['id', 'province_id'];

    // Ikut tampil di JSON: "Kota Surabaya" / "Kabupaten Sidoarjo"
    protected $appends = ['full_name'];

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => ucfirst($this->type) . ' ' . $this->name);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}