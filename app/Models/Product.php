<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    protected $fillable = [
        'name', 'price', 'quantity', 'old_price', 'image', 
        'category_id', 'description', 'content', 'status', 'slug'
    ];

    // Scope: Chỉ lấy sản phẩm đang hoạt động
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope: Chỉ lấy sản phẩm còn hàng
    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    // Accessor: Tự động định dạng giá tiền
    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format($this->price) . 'đ',
        );
    }

    // Accessor: Lấy danh sách ảnh từ Storage (100% Uploaded files)
    protected function imagesList(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (empty($this->image)) return [];
                
                $files = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->image))));
                
                return array_map(function($file) {
                    if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
                        return $file;
                    }
                    return asset('storage/' . $file);
                }, $files);
            },
        );
    }

    // Accessor: Lấy ảnh đầu tiên của sản phẩm
    protected function firstImage(): Attribute
    {
        return Attribute::make(
            get: function () {
                $images = $this->images_list; // Laravel tự động hiểu imagesList() là images_list
                return (!empty($images) && isset($images[0])) ? $images[0] : '';
            },
        );
    }

    // Accessor: Tính phần trăm giảm giá
    protected function discountPercentage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->old_price > $this->price) {
                    return round((($this->old_price - $this->price) / $this->old_price) * 100);
                }
                return 0;
            },
        );
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class, 'category_id', 'id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
