<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('slug', 120)->unique();
            $t->boolean('is_system')->default(false);
            $t->unsignedSmallInteger('sort')->default(100);
            $t->timestamps();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('disk', 32);
            $t->string('directory');                 // generated; never derived from the client filename
            $t->string('master_path')->nullable();   // private, metadata-free master used for re-cropping
            $t->string('original_name')->nullable(); // for search only; never used on disk
            $t->string('mime', 64);
            $t->unsignedInteger('width');
            $t->unsignedInteger('height');
            $t->unsignedBigInteger('size');          // bytes of the uploaded file
            $t->char('sha256', 64)->index();
            $t->boolean('has_alpha')->default(false);
            $t->char('color', 7)->nullable();        // average colour, used as a loading placeholder
            $t->json('variants');
            $t->unsignedInteger('version')->default(1);
            $t->string('title')->nullable();
            $t->string('alt', 500)->nullable();
            $t->boolean('is_decorative')->default(false);
            $t->string('caption', 1000)->nullable();
            $t->text('description')->nullable();
            $t->string('credit', 500)->nullable();   // copyright / attribution
            $t->string('source', 500)->nullable();   // photographer or source
            $t->unsignedTinyInteger('focal_x')->default(50);
            $t->unsignedTinyInteger('focal_y')->default(50);
            $t->json('crop')->nullable();            // {x,y,w,h} in % of the master, rotate in degrees
            $t->foreignId('category_id')->nullable()->constrained('media_categories')->nullOnDelete();
            $t->json('tags')->nullable();
            $t->boolean('is_private')->default(false)->index();
            $t->string('legacy_path')->nullable()->unique(); // original URL on the old website
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('media_usages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $t->string('usable_type');
            $t->unsignedBigInteger('usable_id');
            $t->string('field', 191);
            $t->timestamps();
            $t->unique(['media_id', 'usable_type', 'usable_id', 'field']);
            $t->index(['usable_type', 'usable_id']);
        });

        Schema::create('galleries', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug', 120)->unique();
            $t->text('description')->nullable();
            $t->json('items');
            $t->string('status', 24)->default('draft')->index();
            $t->timestamp('publish_at')->nullable()->index();
            $t->timestamp('published_at')->nullable();
            $t->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        foreach (['people' => 'photo_media_id', 'news_items' => 'image_media_id', 'talks' => 'image_media_id', 'meetings' => 'image_media_id'] as $table => $col) {
            Schema::table($table, fn (Blueprint $t) => $t->foreignId($col)->nullable()->constrained('media')->nullOnDelete());
        }
    }

    public function down(): void
    {
        foreach (['people' => 'photo_media_id', 'news_items' => 'image_media_id', 'talks' => 'image_media_id', 'meetings' => 'image_media_id'] as $table => $col) {
            Schema::table($table, fn (Blueprint $t) => $t->dropConstrainedForeignId($col));
        }
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('media_usages');
        Schema::dropIfExists('media');
        Schema::dropIfExists('media_categories');
    }
};
