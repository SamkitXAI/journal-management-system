<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIssuesTable extends Migration
{
    public function up()
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('journal_id')->constrained()->onDelete('cascade');

            // Identification
            $table->string('volume')->nullable();
            $table->string('issue_number')->nullable();
            $table->string('title')->nullable();
            $table->string('slug')->unique();

            // Publishing Info
            $table->date('published_at')->nullable();
            $table->boolean('is_current')->default(false);
            $table->enum('access_type', ['open', 'subscription', 'hybrid'])->default('open');

            // Editorial Info
            $table->string('editor_in_chief')->nullable();
            $table->json('editorial_board')->nullable();

            // Display
            $table->string('cover_image')->nullable();
            $table->text('summary')->nullable();
            $table->integer('article_count')->default(0);

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('issues');
    }
}

