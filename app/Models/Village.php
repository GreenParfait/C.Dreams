<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Village extends Model
{
    use HasPublicUuid;

    protected $fillable = ['district_id', 'code', 'type', 'name'];

    protected $hidden = ['id', 'district_id'];

    // "Kelurahan Gubeng" / "Desa Tarik"
    protected $appends = ['full_name'];

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => ucfirst($this->type) . ' ' . $this->name);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}