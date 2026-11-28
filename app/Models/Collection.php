<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicUuid;

class Collection extends Model {
    use HasPublicUuid;
    protected $fillable = ['name', 'slug', 'description', 'cover_image', 'featured_product_id', 'sort_order', 'is_active'];
    public function featuredProduct() { return $this->belongsTo(Product::class, 'featured_product_id'); }
    public function styleHints() { return $this->hasMany(StyleHint::class); }
}