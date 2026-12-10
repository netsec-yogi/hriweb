<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Institutional content model. Legacy primary keys are kept in `legacy_id`
 * columns so the importer is idempotent and old references stay traceable.
 */
return new class extends Migration
{
    private function workflow(Blueprint $t): void
    {
        $t->string('status', 24)->default('draft')->index();
        $t->timestamp('publish_at')->nullable()->index();
        $t->timestamp('published_at')->nullable();
        $t->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
        $t->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
    }

    public function up(): void
    {
        Schema::create('disciplines', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('slug', 64)->unique(); // Mathematics | Physics | Administration (legacy URL casing)
            $t->string('name');
            $t->string('name_hi')->nullable();
            $t->timestamps();
        });

        Schema::create('designations', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('name');
            $t->string('name_hi')->nullable();
            $t->string('group', 32)->nullable()->index(); // fac|adjunct-fac|visit-fac|pdf|grad-stu|msc-stu|staff
            $t->unsignedSmallInteger('rank')->default(100);
            $t->timestamps();
        });

        Schema::create('affiliations', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('name');
            $t->string('name_hi')->nullable();
            $t->string('acronym')->nullable();
            $t->string('place')->nullable();
            $t->string('country')->nullable();
            $t->timestamps();
        });

        Schema::create('people', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('slug', 120)->unique(); // legacy profile URL segment (e-mail local part)
            $t->string('first_name');
            $t->string('middle_name')->nullable();
            $t->string('last_name')->nullable();
            $t->string('first_name_hi')->nullable();
            $t->string('middle_name_hi')->nullable();
            $t->string('last_name_hi')->nullable();
            $t->string('gender', 16)->nullable();
            $t->string('email')->nullable();
            $t->string('email2')->nullable();
            $t->string('phone_office')->nullable();
            $t->string('phone_office2')->nullable();
            $t->string('room_no', 32)->nullable();
            $t->string('personal_site')->nullable();
            $t->text('research_area')->nullable();
            $t->text('interest_area')->nullable();
            $t->text('biography')->nullable();
            $t->string('photo_path')->nullable();
            $t->string('orcid', 32)->nullable();
            $t->boolean('is_public')->default(true)->index();
            $t->timestamps();
        });

        Schema::create('person_positions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $t->foreignId('discipline_id')->constrained()->cascadeOnDelete();
            $t->foreignId('designation_id')->constrained()->cascadeOnDelete();
            $t->string('subgroup')->nullable();
            $t->foreignId('affiliation_id')->nullable()->constrained()->nullOnDelete();
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->boolean('is_current')->default(true)->index();
            $t->timestamps();
            $t->index(['discipline_id', 'designation_id', 'is_current']);
        });

        Schema::create('publications', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->text('title');
            $t->text('other_authors')->nullable();
            $t->string('journal')->nullable();
            $t->string('url')->nullable();
            $t->string('arxiv_id', 64)->nullable()->index();
            $t->string('doi', 128)->nullable();
            $t->string('kind', 32)->default('published'); // published|to_appear|preprint|conference_proceedings
            $t->unsignedSmallInteger('year')->nullable()->index();
            $t->foreignId('discipline_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('person_publication', function (Blueprint $t) {
            $t->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $t->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $t->boolean('is_top5')->default(false);
            $t->primary(['person_id', 'publication_id']);
        });

        Schema::create('talks', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('category', 32)->default('seminar')->index(); // seminar|colloquium|foundation-day|triveni|mehta|harish-chandra
            $t->foreignId('discipline_id')->nullable()->constrained()->nullOnDelete();
            $t->string('subgroup')->nullable();
            $t->string('title');
            $t->string('title_hi')->nullable();
            $t->string('speaker');
            $t->foreignId('affiliation_id')->nullable()->constrained()->nullOnDelete();
            $t->text('abstract')->nullable();
            $t->date('talk_date')->nullable()->index();
            $t->string('talk_time', 32)->nullable();
            $t->string('venue')->nullable();
            $t->string('tentative_period')->nullable();
            $this->workflow($t);
            $t->timestamps();
        });

        Schema::create('meetings', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('name');
            $t->string('name_hi')->nullable();
            $t->string('kind', 32)->default('workshop'); // school|workshop|conference|meeting
            $t->string('scope', 16)->nullable(); // national|international
            $t->text('description')->nullable();
            $t->string('url')->nullable();
            $t->date('start_date')->nullable()->index();
            $t->date('end_date')->nullable();
            $this->workflow($t);
            $t->timestamps();
        });

        Schema::create('meeting_discipline', function (Blueprint $t) {
            $t->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            $t->foreignId('discipline_id')->constrained()->cascadeOnDelete();
            $t->primary(['meeting_id', 'discipline_id']);
        });

        Schema::create('news_items', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('locale', 5)->default('en')->index();
            $t->text('body')->nullable();
            $t->string('url')->nullable();
            $t->string('kind', 24)->default('news'); // news|award|announcement
            $t->date('news_date')->nullable()->index();
            $t->boolean('is_archived')->default(false)->index();
            $this->workflow($t);
            $t->timestamps();
        });

        Schema::create('tenders', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('legacy_id')->nullable()->unique();
            $t->string('reference_no');
            $t->string('category')->nullable();
            $t->text('description');
            $t->string('file_path')->nullable();
            $t->dateTime('submission_deadline')->nullable();
            $t->dateTime('opening_at')->nullable();
            $t->dateTime('extended_deadline')->nullable();
            $t->boolean('is_archived')->default(false)->index();
            $this->workflow($t);
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('path')->unique(); // public URL, legacy form, e.g. /about/history/
            $t->string('locale', 5)->default('en');
            $t->string('title');
            $t->string('summary', 500)->nullable();
            $t->string('layout', 32)->default('standard'); // standard|wide|landing
            $t->json('sections');       // ordered list of structured blocks
            $t->json('seo')->nullable(); // description, og_image, noindex
            $t->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            $t->string('legacy_source')->nullable();
            $this->workflow($t);
            $t->timestamps();
            $t->softDeletes();
        });

        // Snapshot of any versioned model; enables preview, diff and rollback.
        Schema::create('content_revisions', function (Blueprint $t) {
            $t->id();
            $t->morphs('revisionable');
            $t->unsignedInteger('version');
            $t->json('data');
            $t->string('status', 24);
            $t->string('note')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
            $t->unique(['revisionable_type', 'revisionable_id', 'version'], 'content_revisions_revisionable_version_unique'); // explicit: default name is 66 chars (MySQL max 64)
        });

        Schema::create('review_comments', function (Blueprint $t) {
            $t->id();
            $t->morphs('commentable');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 24); // submit|start_review|approve|reject|comment|publish|unpublish|archive
            $t->text('body')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('key', 32)->unique(); // primary|footer|quick|primary_hi
            $t->string('label');
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $t->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $t->string('label');
            $t->string('url');
            $t->boolean('new_tab')->default(false);
            $t->unsignedSmallInteger('position')->default(0);
            $t->boolean('is_visible')->default(true);
            $t->timestamps();
        });

        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('category', 48)->nullable()->index();
            $t->string('disk', 16)->default('public');
            $t->string('path');
            $t->string('public_path')->nullable()->unique(); // legacy URL kept for the file, e.g. /holidays.pdf
            $t->string('mime', 100);
            $t->unsignedBigInteger('size');
            $t->string('sha256', 64)->index();
            $t->string('scan_status', 16)->default('pending'); // pending|clean|infected|skipped
            $t->boolean('is_public')->default(true);
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_url');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->timestamp('last_hit_at')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->json('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'redirects', 'documents', 'menu_items', 'menus', 'review_comments', 'content_revisions', 'pages',
            'tenders', 'news_items', 'meeting_discipline', 'meetings', 'talks', 'person_publication', 'publications',
            'person_positions', 'people', 'affiliations', 'designations', 'disciplines'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
