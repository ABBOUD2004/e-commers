<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // جدول التصنيفات
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable(); // أيقونة FontAwesome مثلاً
            $table->timestamps();
        });

        // جدول المنتجات
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete(); // لو اتحذف الكاتيجوري يخلي القيمة NULL
            $table->string('name');              // اسم المنتج
            $table->string('image')->nullable(); // صورة رئيسية للمنتج
            $table->decimal('price', 10, 2);     // السعر الحالي
            $table->decimal('old_price', 10, 2)->nullable(); // السعر القديم
            $table->decimal('discount', 10, 2)->nullable();  // الخصم
            $table->enum('section', ['new', 'bestseller', 'featured'])->default('new'); // القسم
            $table->timestamps();
        });

        // جدول الصور الإضافية للمنتج (Gallery)
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('image_path');
            $table->timestamps();
        });

        // جدول ألوان المنتج
        Schema::create('product_colors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('color_name');
            $table->string('color_code'); // لون CSS أو hex
            $table->string('image_path')->nullable(); // صورة اللون إذا موجودة
            $table->timestamps();
        });

        // جدول خيارات التخزين
        Schema::create('product_storages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('storage_size');
            $table->timestamps();
        });

        // جدول مواصفات المنتج
        Schema::create('product_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('name'); // مثال: Screen, CPU
            $table->string('value'); // مثال: 6.7", A16 Bionic
            $table->timestamps();
        });

        // جدول تقييمات المستخدمين
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->tinyInteger('rating'); // 1-5
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('product_specs');
        Schema::dropIfExists('product_storages');
        Schema::dropIfExists('product_colors');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
