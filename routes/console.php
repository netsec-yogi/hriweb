<?php

use App\Models\LoginEvent;
use Illuminate\Support\Facades\Schedule;

Schedule::command('hri:security-digest')->hourly()->withoutOverlapping();
Schedule::command('hri:security-digest --daily')->dailyAt('08:00')->timezone('Asia/Kolkata');
Schedule::command('queue:prune-failed --hours=720')->daily();
// Keep authentication records for at least one year (CERT-In: 180 days minimum).
Schedule::call(fn () => LoginEvent::where('created_at', '<', now()->subDays(400))->delete())->daily();

// Automated compliance indicators (GIGW website monitoring plan); results shown on Admin → Compliance.
Schedule::command('hri:compliance-check')->dailyAt('02:30')->timezone('Asia/Kolkata')->withoutOverlapping()->runInBackground();
Schedule::call(fn () => \App\Models\ComplianceCheckResult::where('created_at', '<', now()->subDays(400))->delete())->weekly();
