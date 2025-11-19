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
        Schema::table('product', function (Blueprint $table) {
              $table->string('thumbnail', 255)->change();
            $table->string('images', 255)->change();
             $table->string('cat', 255)->change();
            $table->string('sub_cat', 255)->change();
            $table->string('end_cat', 255)->change();
            $table->string('occasion', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->string('thumbnail', 255)->change();
            $table->string('images', 255)->change();
             $table->string('cat', 255)->change();
            $table->string('sub_cat', 255)->change();
            $table->string('end_cat', 255)->change();
            $table->string('occasion', 255)->change();
        });
    }
};
