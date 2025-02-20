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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('availaiblity');
            $table->string('category');
            $table->string('size');
            $table->string('sale');
            $table->string('price');
            $table->string('days');
            $table->string('stars');
            $table->string('image 1');
            $table->string('image 2')->nullable();
            $table->string('image 3')->nullable();
            $table->string('image 4')->nullable();
            $table->longText('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
