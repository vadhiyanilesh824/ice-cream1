<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('image')->nullable();
    $table->decimal('price', 10, 2);

    // Category
    $table->unsignedBigInteger('category_id');
    $table->foreign('category_id')
          ->references('id')->on('categories')
          ->onDelete('cascade');

    // Brand
    $table->unsignedBigInteger('brand_id')->nullable();
    $table->foreign('brand_id')
          ->references('id')->on('brands')
          ->nullOnDelete();

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
