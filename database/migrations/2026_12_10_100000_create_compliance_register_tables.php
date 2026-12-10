<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Website Compliance & Certifications module.
 *
 * compliance_standards     – the standards register and the source of every public compliance statement
 * compliance_requirements  – the applicable requirements of each standard (mandatory / recommended / conditional)
 * compliance_evidence      – immutable, versioned evidence files (reports, certificates, checklists)
 * compliance_check_results – results of automated checks (never a substitute for a formal assessment)
 * compliance_records       – (existing) findings, incidents and corrective actions, now linkable to a standard
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compliance_standards', function (Blueprint $t) {
            $t->id();
            $t->string('key', 64)->unique();
            $t->string('name');
            $t->string('short_name', 120);                       // label used in the footer
            $t->string('issuing_authority')->nullable();         // standards body (W3C, ISO/IEC, MeitY/NIC…)
            $t->string('version', 120)->nullable();
            $t->string('category', 32)->index();
            $t->string('jurisdiction', 16)->default('india');    // india | international
            $t->string('applicability', 16)->default('mandatory'); // mandatory | recommended | conditional | not_applicable
            $t->text('applicability_note')->nullable();
            $t->text('description')->nullable();                 // public description
            $t->string('compliance_status', 24)->default('not_verified'); // not_verified | in_progress | compliant
            $t->string('certification_status', 24)->default('none');      // none | assessment_in_progress | assessed | certified | withdrawn
            $t->date('effective_on')->nullable();
            $t->date('certified_on')->nullable();
            $t->date('expires_on')->nullable()->index();
            $t->string('certificate_reference')->nullable();
            $t->string('certifying_body')->nullable();           // the body that issued the certificate / assessment
            $t->foreignId('certificate_evidence_id')->nullable();
            $t->boolean('certificate_public')->default(false);
            $t->string('verification_url', 500)->nullable();
            $t->json('certification_approval')->nullable();       // who approved, office-order reference, when
            $t->unsignedInteger('display_order')->default(100);
            $t->boolean('show_in_footer')->default(false);
            $t->boolean('show_on_page')->default(true);
            $t->boolean('show_badge')->default(false);
            $t->foreignId('badge_media_id')->nullable()->constrained('media')->nullOnDelete();
            $t->string('badge_authorisation')->nullable();       // reference to the issuing authority's permission to use its mark
            $t->string('details_url', 500)->nullable();          // optional link to further public information
            $t->date('last_verified_on')->nullable();
            $t->foreignId('last_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $t->text('verification_note')->nullable();
            $t->text('internal_remarks')->nullable();             // never shown publicly
            $t->string('publication_mode', 12)->default('manual'); // auto | manual
            $t->json('published_snapshot')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('has_unpublished_changes')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('compliance_requirements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('standard_id')->constrained('compliance_standards')->cascadeOnDelete();
            $t->string('ref', 48)->nullable();                   // clause / criterion number
            $t->string('title', 500);
            $t->string('obligation', 16)->default('mandatory');  // mandatory | recommended | conditional
            $t->string('condition_note')->nullable();            // when a conditional requirement applies
            $t->string('status', 16)->default('not_assessed');   // not_assessed | implemented | partial | gap | not_applicable
            $t->text('implementation')->nullable();              // how / where it is met
            $t->string('check_key', 48)->nullable();             // linked automated check
            $t->unsignedInteger('sort')->default(0);
            $t->timestamp('reviewed_at')->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['standard_id', 'sort']);
        });

        Schema::create('compliance_evidence', function (Blueprint $t) {
            $t->id();
            $t->foreignId('standard_id')->nullable()->constrained('compliance_standards')->nullOnDelete();
            $t->foreignId('compliance_record_id')->nullable()->constrained('compliance_records')->nullOnDelete();
            $t->string('kind', 32)->index();
            $t->string('title');
            $t->unsignedInteger('version')->default(1);
            $t->foreignId('supersedes_id')->nullable()->constrained('compliance_evidence')->nullOnDelete();
            $t->boolean('is_current')->default(true);
            $t->string('disk', 32)->default('local');
            $t->string('path');
            $t->string('original_name')->nullable();
            $t->string('mime', 100);
            $t->unsignedBigInteger('size');
            $t->char('sha256', 64);
            $t->string('scan_status', 16);
            $t->date('assessed_on')->nullable();
            $t->string('agency')->nullable();
            $t->string('responsible_officer')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('compliance_check_results', function (Blueprint $t) {
            $t->id();
            $t->uuid('run_id')->index();
            $t->string('check', 48)->index();
            $t->string('status', 8);                             // pass | warn | fail | error | skip
            $t->string('summary', 500);
            $t->json('details')->nullable();
            $t->string('target', 500)->nullable();
            $t->timestamp('created_at')->useCurrent()->index();
        });

        Schema::table('compliance_records', function (Blueprint $t) {
            $t->foreignId('standard_id')->nullable()->after('category')->constrained('compliance_standards')->nullOnDelete();
            $t->string('responsible_officer')->nullable()->after('owner_id');
            $t->text('corrective_action')->nullable()->after('summary');
            $t->date('closed_on')->nullable()->after('due_on');
        });
    }

    public function down(): void
    {
        Schema::table('compliance_records', function (Blueprint $t) {
            $t->dropConstrainedForeignId('standard_id');
            $t->dropColumn(['responsible_officer', 'corrective_action', 'closed_on']);
        });
        Schema::dropIfExists('compliance_check_results');
        Schema::dropIfExists('compliance_evidence');
        Schema::dropIfExists('compliance_requirements');
        Schema::dropIfExists('compliance_standards');
    }
};
