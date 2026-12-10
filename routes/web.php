<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin portal — IP-bound, 2FA-mandatory, idle timeout, no indexing.
|--------------------------------------------------------------------------
*/
Route::prefix(config('hri.admin_prefix'))->name('admin.')->middleware(['admin.network'])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:admin-login');
    });
    Route::get('two-factor', [Admin\AuthController::class, 'showChallenge'])->name('2fa.challenge');
    Route::post('two-factor', [Admin\AuthController::class, 'challenge'])->middleware('throttle:admin-login');

    Route::middleware(['auth', 'admin.idle'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('two-factor/setup', [Admin\TwoFactorController::class, 'setup'])->name('2fa.setup');
        Route::post('two-factor/setup', [Admin\TwoFactorController::class, 'confirm'])->middleware('throttle:admin-login');

        Route::middleware('admin.2fa')->group(function () {
            Route::get('/', Admin\DashboardController::class)->name('dashboard');
            Route::get('two-factor/recovery-codes', [Admin\TwoFactorController::class, 'recovery'])->name('2fa.recovery');
            Route::get('confirm', [Admin\AuthController::class, 'showReauth'])->name('reauth');
            Route::post('confirm', [Admin\AuthController::class, 'reauth'])->middleware('throttle:admin-login');
            Route::get('account', [Admin\AccountController::class, 'show'])->name('account');
            Route::put('account/password', [Admin\AccountController::class, 'updatePassword'])->middleware('admin.reauth')->name('account.password');
            Route::post('two-factor/recovery-codes', [Admin\TwoFactorController::class, 'regenerate'])->middleware('admin.reauth')->name('2fa.regenerate');

            Route::get('documents', [Admin\DocumentController::class, 'index'])->middleware('can:documents.manage')->name('documents.index');
            Route::post('documents', [Admin\DocumentController::class, 'store'])->middleware(['can:documents.manage', 'throttle:uploads'])->name('documents.store');
            Route::delete('documents/{document}', [Admin\DocumentController::class, 'destroy'])->middleware('can:documents.manage')->name('documents.destroy');

            Route::get('menus', [Admin\MenuController::class, 'index'])->middleware('can:menus.manage')->name('menus.index');
            Route::put('menus/{menu}', [Admin\MenuController::class, 'update'])->middleware('can:menus.manage')->name('menus.update');

            Route::middleware('can:security.manage')->group(function () {
                Route::get('security', [Admin\SecurityController::class, 'index'])->name('security.index');
                Route::middleware('admin.reauth')->group(function () {
                    Route::post('security/networks', [Admin\SecurityController::class, 'storeNetwork'])->name('security.networks.store');
                    Route::delete('security/networks/{network}', [Admin\SecurityController::class, 'destroyNetwork'])->name('security.networks.destroy');
                    Route::delete('security/sessions/{id}', [Admin\SecurityController::class, 'revokeSession'])->name('security.sessions.destroy');
                });
            });
            Route::middleware('can:media.manage')->prefix('media')->name('media.')->group(function () {
                Route::get('/', [Admin\MediaController::class, 'index'])->name('index');
                Route::get('lookup', [Admin\MediaController::class, 'lookup'])->name('lookup');
                Route::post('/', [Admin\MediaController::class, 'store'])->middleware('throttle:media-upload')->name('store');
                Route::post('bulk', [Admin\MediaController::class, 'bulk'])->name('bulk');
                Route::post('categories', [Admin\MediaController::class, 'storeCategory'])->name('categories.store');
                Route::put('categories/{category}', [Admin\MediaController::class, 'updateCategory'])->name('categories.update');
                Route::delete('categories/{category}', [Admin\MediaController::class, 'destroyCategory'])->name('categories.destroy');
                Route::get('{media}', [Admin\MediaController::class, 'show'])->name('show');
                Route::put('{media}', [Admin\MediaController::class, 'update'])->name('update');
                Route::post('{media}/replace', [Admin\MediaController::class, 'replace'])->middleware('throttle:media-upload')->name('replace');
                Route::get('{media}/master', [Admin\MediaController::class, 'master'])->name('master');
                Route::get('{media}/file/{file}', [Admin\MediaController::class, 'file'])->where('file', '[a-z]+\.(jpg|png|webp|avif)')->name('file');
                Route::delete('{media}', [Admin\MediaController::class, 'destroy'])->middleware(['can:media.delete', 'admin.reauth'])->name('destroy');
            });
            Route::middleware('can:branding.manage')->group(function () {
                Route::get('branding', [Admin\BrandingController::class, 'index'])->name('branding.index');
                Route::put('branding', [Admin\BrandingController::class, 'update'])->name('branding.update');
                Route::middleware('admin.reauth')->group(function () {
                    Route::post('branding/emblem', [Admin\BrandingController::class, 'store'])->name('branding.store');
                    Route::post('branding/emblem/restore', [Admin\BrandingController::class, 'restore'])->name('branding.restore');
                    Route::delete('branding/emblem', [Admin\BrandingController::class, 'destroy'])->name('branding.destroy');
                });
            });
            // Website Compliance & Certifications
            Route::prefix('compliance')->name('compliance.')->middleware('can:compliance.view')->group(function () {
                Route::get('/', [Admin\ComplianceController::class, 'index'])->name('index');
                Route::get('checks', [Admin\ComplianceController::class, 'checks'])->name('checks');
                Route::post('checks/run', [Admin\ComplianceController::class, 'runChecks'])->middleware(['can:compliance.manage', 'throttle:6,60'])->name('checks.run');
                Route::middleware('can:compliance.evidence')->group(function () {
                    Route::get('evidence', [Admin\ComplianceEvidenceController::class, 'index'])->name('evidence.index');
                    Route::post('evidence', [Admin\ComplianceEvidenceController::class, 'store'])->middleware('throttle:uploads')->name('evidence.store');
                    Route::get('evidence/{evidence}/download', [Admin\ComplianceEvidenceController::class, 'download'])->name('evidence.download');
                });
                Route::get('standards/create', [Admin\ComplianceController::class, 'create'])->middleware('can:compliance.manage')->name('create');
                Route::post('standards', [Admin\ComplianceController::class, 'store'])->middleware('can:compliance.manage')->name('store');
                Route::post('standards/reorder', [Admin\ComplianceController::class, 'reorder'])->middleware('can:compliance.display')->name('reorder');
                Route::get('standards/{standard}', [Admin\ComplianceController::class, 'edit'])->name('edit');
                Route::put('standards/{standard}', [Admin\ComplianceController::class, 'update'])->name('update');
                Route::delete('standards/{standard}', [Admin\ComplianceController::class, 'destroy'])->middleware(['can:compliance.manage', 'admin.reauth'])->name('destroy');
                Route::post('standards/{standard}/requirements', [Admin\ComplianceController::class, 'storeRequirement'])->middleware('can:compliance.manage')->name('requirements.store');
                Route::put('requirements/{requirement}', [Admin\ComplianceController::class, 'updateRequirement'])->middleware('can:compliance.manage')->name('requirements.update');
                Route::post('requirements/{requirement}/review', [Admin\ComplianceController::class, 'reviewRequirement'])->middleware('can:compliance.verify')->name('requirements.review');
                Route::delete('requirements/{requirement}', [Admin\ComplianceController::class, 'destroyRequirement'])->middleware('can:compliance.manage')->name('requirements.destroy');
                // Status changes that make public claims need a fresh authenticator confirmation.
                Route::post('standards/{standard}/verify', [Admin\ComplianceController::class, 'verify'])->middleware(['can:compliance.verify', 'admin.reauth'])->name('verify');
                Route::post('standards/{standard}/certify', [Admin\ComplianceController::class, 'certify'])->middleware(['can:compliance.certify', 'admin.reauth'])->name('certify');
                Route::post('standards/{standard}/publish', [Admin\ComplianceController::class, 'publish'])->middleware(['can:compliance.publish', 'admin.reauth'])->name('publish');
                Route::post('standards/{standard}/unpublish', [Admin\ComplianceController::class, 'unpublish'])->middleware(['can:compliance.publish', 'admin.reauth'])->name('unpublish');
            });
            Route::get('audit', [Admin\SecurityController::class, 'audit'])->middleware('can:audit.view')->name('audit');

            Route::middleware(['can:users.manage', 'admin.reauth'])->group(function () {
                Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
                Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
                Route::put('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
                Route::post('users/{user}/unlock', [Admin\UserController::class, 'unlock'])->name('users.unlock');
                Route::post('users/{user}/reset-2fa', [Admin\UserController::class, 'resetTwoFactor'])->name('users.reset2fa');
            });

            // Registry-driven content types (pages, news, talks, meetings, tenders, people, publications, redirects, compliance)
            Route::prefix('content/{resource}')->name('resource.')->where(['resource' => '[a-z_]+', 'id' => '[0-9]+'])->group(function () {
                Route::get('/', [Admin\ResourceController::class, 'index'])->name('index');
                Route::get('create', [Admin\ResourceController::class, 'create'])->name('create');
                Route::post('/', [Admin\ResourceController::class, 'store'])->name('store');
                Route::get('{id}', [Admin\ResourceController::class, 'edit'])->name('edit');
                Route::put('{id}', [Admin\ResourceController::class, 'update'])->name('update');
                Route::delete('{id}', [Admin\ResourceController::class, 'destroy'])->middleware('admin.reauth')->name('destroy');
                Route::post('{id}/workflow', [Admin\ResourceController::class, 'transition'])->name('transition');
                Route::post('{id}/revisions/{revision}/restore', [Admin\ResourceController::class, 'rollback'])->name('rollback');
                Route::get('{id}/preview', [Admin\ResourceController::class, 'preview'])->name('preview');
            });
        });
    });
});

/*
|--------------------------------------------------------------------------
| Public website — legacy URL structure preserved.
|--------------------------------------------------------------------------
*/
Route::get('/', Site\HomeController::class)->name('home');
Route::get('search', Site\SearchController::class)->middleware('throttle:search')->name('search');
Route::get('sitemap.xml', [Site\SitemapController::class, 'xml']);
Route::get('robots.txt', [Site\SitemapController::class, 'robots']);
Route::get('sitemap', [Site\SitemapController::class, 'html']);
Route::get('documents/{document}', [Site\LegacyAssetController::class, 'document'])->name('documents.show');
// Stable image addresses used inside rich text; always point at the current file of a library image.
Route::get('media/{uuid}/{variant?}', Site\MediaController::class)->where(['uuid' => '[0-9a-f\-]{36}', 'variant' => 'thumb|small|medium|large|xlarge|square'])->name('media.stable');
Route::get('gallery', [Site\GalleryController::class, 'index']);
Route::get('website-compliance', [Site\ComplianceController::class, 'index']);
Route::get('website-compliance/certificate/{key}', [Site\ComplianceController::class, 'certificate'])->where('key', '[a-z0-9\-]+');
Route::get('gallery/{slug}', [Site\GalleryController::class, 'show'])->where('slug', '[a-z0-9\-]+');

Route::get('people/{discipline}', [Site\PeopleController::class, 'discipline'])->where('discipline', 'Mathematics|Physics|Administration');
Route::get('people/{discipline}/{segment}/{lang?}', [Site\PeopleController::class, 'show'])
    ->where(['discipline' => 'Mathematics|Physics|Administration', 'segment' => '[A-Za-z0-9_\-.]+', 'lang' => 'hi']);

Route::get('academics/{discipline}/alumni', [Site\PeopleController::class, 'alumni'])->where('discipline', 'mathematics|physics');
Route::get('academics/{discipline}/activities', fn (string $discipline) => app(Site\MeetingController::class)->index($discipline))->where('discipline', 'mathematics|physics');
Route::get('academics/{discipline}/publications', [Site\PublicationController::class, 'index'])->where('discipline', 'mathematics|physics');
Route::get('academics/{discipline}/seminars-colloquia', fn (string $discipline) => app(Site\TalkController::class)->index(request(), null, $discipline))->where('discipline', 'mathematics|physics');
Route::get('academics/{discipline}/activities/all/seminars_colloquia', fn (string $discipline) => app(Site\TalkController::class)->index(request(), null, $discipline))->where('discipline', 'mathematics|physics');
Route::get('academics/{discipline}/activities/all/meetings', fn (string $discipline) => app(Site\MeetingController::class)->index($discipline))->where('discipline', 'mathematics|physics');
Route::get('academics/seminars-colloquia', fn () => app(Site\TalkController::class)->index(request()));

Route::get('seminars', fn () => app(Site\TalkController::class)->index(request(), 'seminar'));
Route::get('talks', fn () => app(Site\TalkController::class)->index(request()));
Route::get('colloquia', fn () => app(Site\TalkController::class)->index(request(), 'colloquium'));
Route::get('colloquia/{discipline}', fn (string $discipline) => app(Site\TalkController::class)->index(request(), 'colloquium', $discipline))->where('discipline', 'mathematics|physics');
foreach (['foundation-day', 'triveni', 'mehta', 'harish-chandra'] as $series) {
    Route::get($series, fn () => app(Site\TalkController::class)->index(request(), $series));
}
Route::get('events', fn () => app(Site\MeetingController::class)->index());
Route::get('news', fn () => app(Site\NewsController::class)->index());
Route::get('news/hi', fn () => app(Site\NewsController::class)->index('current', 'hi'));
Route::get('news_hi', fn () => redirect('/news/hi/', 301));
Route::get('news/{slug}', [Site\NewsController::class, 'show'])->where('slug', '[a-z0-9\-]+');
// Legacy /archives/?tenders and /archives/?news (bare query keys) keep working.
Route::get('archives', fn () => request()->query->has('tenders') ? redirect('/tenders/?show=archive', 301) : app(Site\NewsController::class)->index('archive'));
Route::get('awards', fn () => app(Site\NewsController::class)->index('awards'));
Route::get('tenders', [Site\TenderController::class, 'index']);
Route::get('tele-directory', [Site\DirectoryController::class, 'index']);

// Everything else: managed redirects → CMS pages (incl. /hi/ mirrors) → legacy files → 404.
Route::fallback([Site\PageController::class, 'resolve']);
