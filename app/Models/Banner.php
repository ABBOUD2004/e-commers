<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    // لو اسم الجدول غير convention
    // protected $table = 'banners';

    // الأعمدة اللي يمكن تعبئتها بالجافاسكريبت/الداتا
    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'bg_class',
        'text_white',
    ];
}
