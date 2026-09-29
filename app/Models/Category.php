<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    protected $fillable = ['parent_id', 'name_tr', 'name_en', 'slug', 'slug_en', 'description_tr', 'description_en', 'is_active', 'sort_order'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
}
