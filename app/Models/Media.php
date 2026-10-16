<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['disk', 'path', 'filename', 'mime_type', 'alt_tr'];

    public function getPathAttribute(?string $value): ?string
    {
        if ($value === 'https://www.texlabinstruments.com/optimized_images/webp/yanmazlik_dikey.webp') {
            return asset('images/products/dikey-yanmazlik-test-cihazi-v2.png');
        }

        return $value;
    }
}
