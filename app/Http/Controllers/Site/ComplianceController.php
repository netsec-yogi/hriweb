<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ComplianceEvidence;
use App\Models\ComplianceStandard;
use App\Support\ComplianceDisplay;
use App\Support\Seo;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Public "Website compliance" statement. Shows published register entries only; never internal remarks or findings. */
class ComplianceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Site/Compliance', [
            'groups' => ComplianceDisplay::register(),
            'categories' => ComplianceStandard::CATEGORIES,
            'policies' => [
                ['label' => 'Accessibility statement', 'url' => '/accessibility-statement/'],
                ['label' => 'Privacy policy', 'url' => '/privacy-policy/'],
                ['label' => 'Copyright policy', 'url' => '/website-copyright/'],
                ['label' => 'Hyperlinking policy', 'url' => '/hyperlinking-policy/'],
                ['label' => 'Terms and conditions', 'url' => '/terms-conditions/'],
                ['label' => 'Disclaimer', 'url' => '/disclaimer/'],
                ['label' => 'Help', 'url' => '/help/'],
                ['label' => 'Feedback and help desk', 'url' => '/hrifeedback-helpdesk/'],
                ['label' => 'Website policies and information manager', 'url' => '/web-info/'],
            ],
            'seo' => Seo::make('Website standards and compliance',
                'Standards the HRI website complies with, formal certifications and assessments, and their status.', '/website-compliance/', [],
                [['label' => 'Home', 'url' => '/'], ['label' => 'Website standards and compliance']]),
        ]);
    }

    /** Public copy of a certificate, only when the published record explicitly makes it public. */
    public function certificate(string $key): StreamedResponse
    {
        $s = ComplianceStandard::where('key', $key)->whereNotNull('published_snapshot')->firstOrFail();
        $id = $s->published_snapshot['certificate_evidence_id'] ?? null;
        $e = $id ? ComplianceEvidence::whereKey($id)->where('kind', 'certificate')->where('mime', 'application/pdf')->where('scan_status', '!=', 'infected')->first() : null;
        abort_unless($e && ! empty($s->published_snapshot['certificate_url']), 404);

        return Storage::disk($e->disk)->response($e->path, "{$s->key}-certificate.pdf", ['Content-Type' => 'application/pdf', 'Cache-Control' => 'public, max-age=3600']);
    }
}
