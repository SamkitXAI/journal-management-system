<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('manuscripts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('journal_id');
            $table->unsignedBigInteger('user_id'); // journal_user who submitted
            $table->unsignedBigInteger('section_type_id')->nullable(); // Editorial, Review Article, etc.
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('file_path'); // PDF or DOCX path
            $table->text('abstract')->nullable();
            $table->string('status')->default('submitted'); // submitted, under_review, etc.
            $table->string('status_label')->nullable(); // Friendly label
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manuscripts');
    }
};

