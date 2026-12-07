<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kb_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kb_articles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('category_id')->constrained('kb_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('title_en_search')->nullable();
            $table->text('description')->nullable();
            $table->text('symptoms')->nullable();
            $table->json('steps')->nullable();
            $table->json('escalation')->nullable();
            $table->text('approved_reply')->nullable();
            $table->string('responsible_dept')->nullable();
            $table->string('status')->default('draft'); // draft|pending_approval|published|archived
            $table->boolean('featured')->default(false);
            $table->boolean('customer_safe')->default(true);
            $table->boolean('must_read')->default(false);
            $table->json('related_codes')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'featured']);
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['title', 'title_en_search', 'description', 'symptoms', 'approved_reply', 'code'], 'kb_articles_ft');
            }
        });

        Schema::create('kb_article_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('kb_articles')->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason')->nullable();
            $table->json('snapshot');
            $table->timestamps();
        });

        Schema::create('kb_reply_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->nullable()->constrained('kb_articles')->nullOnDelete();
            $table->string('name');
            $table->string('channel')->default('whatsapp'); // whatsapp|call|general
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kb_decision_trees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->nullable()->constrained('kb_articles')->nullOnDelete();
            $table->string('name');
            $table->json('nodes');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kb_synonyms', function (Blueprint $table) {
            $table->id();
            $table->string('term');
            $table->json('aliases');
            $table->timestamps();
        });

        Schema::create('kb_search_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('query');
            $table->unsignedInteger('hit_count')->default(0);
            $table->foreignId('top_article_id')->nullable()->constrained('kb_articles')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('kb_article_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('kb_articles')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_helpful');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('kb_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('kb_articles')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'article_id']);
        });

        Schema::create('kb_recently_viewed', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('kb_articles')->cascadeOnDelete();
            $table->timestamp('viewed_at');
            $table->unique(['user_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kb_recently_viewed');
        Schema::dropIfExists('kb_favorites');
        Schema::dropIfExists('kb_article_feedback');
        Schema::dropIfExists('kb_search_logs');
        Schema::dropIfExists('kb_synonyms');
        Schema::dropIfExists('kb_decision_trees');
        Schema::dropIfExists('kb_reply_templates');
        Schema::dropIfExists('kb_article_versions');
        Schema::dropIfExists('kb_articles');
        Schema::dropIfExists('kb_categories');
    }
};

