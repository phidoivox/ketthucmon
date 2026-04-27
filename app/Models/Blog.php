<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Blog extends Model
{
    protected $fillable = ['title', 'slug', 'image', 'summary', 'content', 'views'];

    // Accessor: Lấy ảnh từ Storage (100% Uploaded files)
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (empty($this->image)) return '';
                
                if (str_starts_with($this->image, 'http')) {
                    return $this->image;
                }

                return asset('storage/' . $this->image);
            },
        );
    }
}
