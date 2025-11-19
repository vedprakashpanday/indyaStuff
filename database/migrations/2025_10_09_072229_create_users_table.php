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
        Schema::create('users', function (Blueprint $table) {
    $table->id();// this is the only auto-increment column (primary key)
    $table->string('name', 255);
    $table->string('email', 255);
    $table->bigInteger('mobile'); // ✅ integer type, NOT auto-increment
    $table->string('Address', 255);
    $table->string('gender', 10);
    $table->string('password', 255);
    $table->string('cpassword', 255);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
