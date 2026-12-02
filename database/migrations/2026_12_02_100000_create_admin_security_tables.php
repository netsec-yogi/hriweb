<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('two_factor_secret')->nullable();          // encrypted cast
            $table->text('two_factor_recovery_codes')->nullable();  // encrypted (hashed codes)
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('failed_logins')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->unsignedBigInteger('legacy_people_id')->nullable()->index();
        });

        // Approved networks for the admin portal. user_id NULL = institution-wide.
        Schema::create('trusted_networks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('cidr', 64);
            $table->string('label');
            $table->boolean('is_emergency')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('justification')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 80)->index();
            $table->nullableMorphs('auditable');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('login_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email')->nullable()->index();
            $table->string('outcome', 32)->index(); // success|failed|locked|ip_denied|2fa_failed|2fa_success|logout
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('user_agent', 512)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('compliance_records', function (Blueprint $table) {
            $table->id();
            $table->string('category', 48)->index(); // vapt, cert_in_incident, accessibility_audit, ...
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('status', 24)->default('open'); // open|in_progress|closed|accepted_risk
            $table->string('severity', 16)->nullable();
            $table->date('performed_on')->nullable();
            $table->date('due_on')->nullable();
            $table->string('reference')->nullable(); // e.g. CERT-In ticket number
            $table->foreignId('document_id')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_records');
        Schema::dropIfExists('login_events');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('trusted_networks');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn([
            'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at', 'is_active', 'failed_logins',
            'locked_until', 'password_changed_at', 'last_login_at', 'last_login_ip', 'legacy_people_id',
        ]));
    }
};
