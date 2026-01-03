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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('authors')->nullable();
            $table->text('abstract')->nullable();
            $table->string('pdf_path')->nullable();
            $table->enum('status', ['draft', 'review', 'ahead_of_print', 'published'])->default('draft');
            $table->enum('access_type', ['full', 'abstract'])->default('full');
            $table->boolean('is_paid')->default(false);
            $table->string('status_label')->default('draft'); // additional display override
            $table->integer('priority')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
