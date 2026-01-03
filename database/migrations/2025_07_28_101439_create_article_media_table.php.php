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
        Schema::create('article_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('article_sections')->nullOnDelete();

            $table->enum('type', ['image', 'table', 'video'])->default('image');
            $table->string('figure_label')->nullable(); // e.g., "Figure 2"
            $table->text('caption')->nullable();
            $table->string('file_path'); // storage path
            $table->integer('embed_order')->default(0); // position in content

            $table->string('status')->default('active');
            $table->integer('priority')->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
