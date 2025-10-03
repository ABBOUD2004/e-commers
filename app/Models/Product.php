<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'main_image',     // ✅ الصورة الرئيسية
        'images',         // ✅ صور إضافية (JSON)
        'colors',         // ✅ ألوان (JSON)
        'capacities',     // ✅ سعات (JSON)
        'price',
        'old_price',
        'discount',
        'section',
        'is_new',         // 🆕 منتج جديد
        'is_bestseller',  // 🔥 الأكثر مبيعًا
        'is_featured',    // ⭐ مميز
    ];

    protected $casts = [
        'images' => 'array',
        'colors' => 'array',
        'capacities' => 'array',
        'is_new' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // ✅ السعر النهائي بعد الخصم
    public function getFinalPriceAttribute()
    {
        return $this->discount > 0 ? $this->price - $this->discount : $this->price;
    }

    // ✅ علاقة مع التصنيف
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✅ المفضلة
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'product_id', 'user_id')->withTimestamps();
    }
}
