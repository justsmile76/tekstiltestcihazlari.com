<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Standard extends Model
{
    protected $fillable = ['code', 'organization', 'slug', 'is_active'];

    public function products(): BelongsToMany { return $this->belongsToMany(Product::class, 'product_standards'); }
}
