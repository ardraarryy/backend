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

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();

            $table->string('image')->nullable();

            // article = berita biasa
            // release = info rilis film
            $table->enum('type', ['article', 'release'])->default('article');

            $table->enum('status', [
                'draft',
                'review',
                'published',
                'archived',
            ])->default('draft');

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_trending')->default(false);

            $table->unsignedBigInteger('views')->default(0);

            $table->timestamp('published_at')->nullable();

            // Khusus halaman rilis film
            $table->date('release_date')->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('director')->nullable();
            $table->string('producer')->nullable();
            $table->string('duration')->nullable();
            $table->string('rating')->nullable();
            $table->text('cast')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['type', 'status']);
            $table->index('views');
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
