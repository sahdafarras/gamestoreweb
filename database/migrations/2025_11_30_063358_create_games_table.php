<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 10, 2); // 0.00 untuk gratis
        $table->string('thumbnail')->nullable(); // cover utama
        $table->string('file_path')->nullable(); // file game (zip/etc)
        $table->decimal('size', 8, 2)->default(0); // size dalam MB
        $table->string('version')->default('1.0.0');
        $table->integer('download_count')->default(0);
        $table->decimal('average_rating', 3, 2)->default(0); // 0.00 - 5.00
        $table->integer('total_ratings')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
