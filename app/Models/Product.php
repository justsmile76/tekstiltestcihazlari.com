<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = ['cover_media_id', 'code', 'name_tr', 'name_en', 'slug', 'short_description_tr', 'is_active', 'is_featured', 'sort_order'];

    public function coverMedia(): BelongsTo { return $this->belongsTo(Media::class, 'cover_media_id'); }
    public function categories(): BelongsToMany { return $this->belongsToMany(Category::class, 'product_categories'); }
    public function standards(): BelongsToMany { return $this->belongsToMany(Standard::class, 'product_standards'); }
}
