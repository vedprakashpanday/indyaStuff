<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
             $table->id();
    $table->string('wish_id')->unique();
    
    // Use unsignedBigInteger for foreign keys
    $table->unsignedBigInteger('pro_id');
    $table->unsignedBigInteger('user_id');

    $table->timestamps();

    // Define foreign keys
    $table->foreign('pro_id')
          ->references('id')
          ->on('product')
          ->onDelete('cascade'); // when product deleted → wishlist item deleted

    $table->foreign('user_id')
          ->references('id')
          ->on('users')
          ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
