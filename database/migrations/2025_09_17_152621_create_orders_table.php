<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    if (!Schema::hasTable('orders')) {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('address');
            $table->string('city');
            $table->string('zip');
            $table->string('shipping_method');
            $table->string('card_name');
            $table->string('card_number');
            $table->string('exp_date');
            $table->string('cvv');
            $table->timestamps();
        });
    }
}

   
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
