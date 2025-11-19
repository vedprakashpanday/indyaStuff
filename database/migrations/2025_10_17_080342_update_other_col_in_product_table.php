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
            $table->text('occasion')->change();
            $table->text('color')->change();
            $table->text('blouse_piece')->change();
            $table->text('material')->change();
              $table->text('thumbnail')->change();
            $table->text('images')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            //
             $table->string('color', 100)->change();
            $table->string('blouse_piece', 10)->change();
            $table->string('material', 100)->change();
             $table->string('thumbnail', 255)->change();
            $table->string('images', 255)->change();
        });
    }
};
