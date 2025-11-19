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
            $table->string('sku_id', 150);
            $table->string('pro_name', 150);
            $table->text('desc');
            $table->string('cat', 255);
            $table->string('sub_cat', 255);
            $table->string('end_cat', 255);
            $table->string('occasion', 255);

            // // Integer columns
            $table->integer('pre_order_stock');  // changed from string to integer
            $table->integer('measurement');      // changed from string to integer
            $table->integer('cost');             // changed from string to integer

            $table->string('color', 100);
            $table->string('blouse_piece', 10);
            $table->string('material', 100);

            // // Timestamp column
            $table->timestamp('delivery_time')->nullable(); // changed to timestamp

            $table->string('thumbnail', 255);
            $table->string('images', 255); // for multiple image filenames (comma-separated or JSON)
        });
 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            //
        });
    }
};
