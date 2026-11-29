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
        // 1. Extend news table
        Schema::table('news', function (Blueprint $table) {
            if (! Schema::hasColumn('news', 'title_en')) {
                $table->string('title_en')->nullable()->after('title');
            }
            if (! Schema::hasColumn('news', 'excerpt_en')) {
                $table->text('excerpt_en')->nullable()->after('excerpt');
            }
            if (! Schema::hasColumn('news', 'is_breaking')) {
                $table->boolean('is_breaking')->default(false)->after('featured');
            }
            if (! Schema::hasColumn('news', 'reporter')) {
                $table->string('reporter')->nullable()->after('author');
            }
            if (! Schema::hasColumn('news', 'tags')) {
                $table->string('tags')->nullable()->after('reporter');
            }
            if (! Schema::hasColumn('news', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('tags');
            }
            if (! Schema::hasColumn('news', 'seo_description')) {
                $table->text('seo_description')->nullable()->after('seo_title');
            }
        });

        // 2. Extend categories table
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'order')) {
                $table->integer('order')->default(0)->after('description');
            }
            if (! Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('order');
            }
            if (! Schema::hasColumn('categories', 'image_url')) {
                $table->string('image_url', 2048)->nullable()->after('is_active');
            }
        });

        // 3. Extend article_comments table
        Schema::table('article_comments', function (Blueprint $table) {
            if (! Schema::hasColumn('article_comments', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
            if (! Schema::hasColumn('article_comments', 'is_approved')) {
                $table->boolean('is_approved')->default(true)->after('body');
            }
        });

        // 4. Create newsletter_subscribers table
        if (! Schema::hasTable('newsletter_subscribers')) {
            Schema::create('newsletter_subscribers', function (Blueprint $table) {
                $table->id();
                $table->string('email')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 5. Create pages table
        if (! Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->string('title_en')->nullable();
                $table->longText('content')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('newsletter_subscribers');

        Schema::table('article_comments', function (Blueprint $table) {
            if (Schema::hasColumn('article_comments', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
            if (Schema::hasColumn('article_comments', 'email')) {
                $table->dropColumn('email');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'image_url')) {
                $table->dropColumn('image_url');
            }
            if (Schema::hasColumn('categories', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('categories', 'order')) {
                $table->dropColumn('order');
            }
        });

        Schema::table('news', function (Blueprint $table) {
            $cols = ['seo_description', 'seo_title', 'tags', 'reporter', 'is_breaking', 'excerpt_en', 'title_en'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('news', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
