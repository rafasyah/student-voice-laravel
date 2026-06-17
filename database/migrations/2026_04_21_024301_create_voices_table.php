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
        Schema::create('voices', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->text('caption');
            $table->enum('tagline', ['senang', 'sedih', 'marah']);
            $table->string('tag_kategori');
            $table->integer('likes_count')->default(0);
            $table->integer('reposts_count')->default(0);
            $table->string('tag_location');
           $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voices');
    }
};
