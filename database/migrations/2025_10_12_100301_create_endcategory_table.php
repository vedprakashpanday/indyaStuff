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
        Schema::create('endcategory', function (Blueprint $table) {
            $table->id();
             $table->string('cat_id',255);
             $table->string('sub_id',255);
             $table->string('end_id',255);
            $table->string('end_name',255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endcategory');
    }
};
