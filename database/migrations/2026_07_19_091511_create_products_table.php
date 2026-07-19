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
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->string('slug')->unique();
        $table->string('sku')->unique();
        $table->text('description');
        $table->decimal('price', 10, 2);
        $table->decimal('offer_price', 10, 2);
        $table->integer('discount')->default(0);
        $table->string('brand');
        $table->integer('stock')->default(10);
        $table->boolean('is_new')->default(0);
        $table->boolean('is_bestseller')->default(0);
        $table->float('rating')->default(4.5);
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
