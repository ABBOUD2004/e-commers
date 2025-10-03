<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
     Schema::create('addresses', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id');
    $table->string('title')->nullable(); // Home / Work
    $table->string('type')->nullable();  // home/work/other
    $table->string('street');
    $table->string('city');
    $table->string('zip');
    $table->string('phone')->nullable();
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});


    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
