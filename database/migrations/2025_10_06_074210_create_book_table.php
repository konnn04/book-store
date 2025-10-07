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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->date('publication_date');
            $table->string('isbn')->unique();
            $table->decimal('price', 8, 2);
            $table->string('cover_image')->nullable();
            $table->text('description')->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('sales_count')->default(0);
            $table->foreignId('bookstore_id')->constrained('bookstores')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
