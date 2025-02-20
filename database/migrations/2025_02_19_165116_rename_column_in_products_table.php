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
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('image 1', 'image_1');
            $table->renameColumn('image 2', 'image_2');
            $table->renameColumn('image 3', 'image_3');
            $table->renameColumn('image 4', 'image_4');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('image 1', 'image_1');
            $table->renameColumn('image 2', 'image_2');
            $table->renameColumn('image 3', 'image_3');
            $table->renameColumn('image 4', 'image_4');
        });
    }
};
