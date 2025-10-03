<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // تحقق من وجود العمود قبل إضافته
            if (!Schema::hasColumn('orders', 'address')) {
                $table->string('address')->nullable();
            }

            if (!Schema::hasColumn('orders', 'city')) {
                $table->string('city')->nullable();
            }

            if (!Schema::hasColumn('orders', 'zip')) {
                $table->string('zip')->nullable();
            }

            if (!Schema::hasColumn('orders', 'shipping_method')) {
                $table->string('shipping_method')->nullable();
            }

            if (!Schema::hasColumn('orders', 'card_name')) {
                $table->string('card_name')->nullable();
            }

            if (!Schema::hasColumn('orders', 'card_number')) {
                $table->string('card_number')->nullable();
            }

            if (!Schema::hasColumn('orders', 'exp_date')) {
                $table->string('exp_date')->nullable();
            }

            if (!Schema::hasColumn('orders', 'cvv')) {
                $table->string('cvv')->nullable();
            }

            if (!Schema::hasColumn('orders', 'total')) {
                $table->decimal('total', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('orders', 'total_price')) {
                $table->decimal('total_price', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'address', 'city', 'zip', 'shipping_method', 'card_name',
                'card_number', 'exp_date', 'cvv', 'total', 'total_price', 'status'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
