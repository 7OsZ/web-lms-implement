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
            $table->string('slug')->unique();
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->year('year');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('cover_image')->nullable();
            $table->integer('pages')->nullable();
            $table->integer('stock_total')->default(0);
            $table->integer('stock_available')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('title');
            $table->index('slug');
            $table->index(['category_id', 'stock_available']);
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
