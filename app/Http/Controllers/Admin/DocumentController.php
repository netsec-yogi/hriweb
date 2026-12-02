<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\AuditLogger;
use App\Services\MalwareScanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Documents', [
            'documents' => Document::latest()->when($request->query('q'), fn ($q, $t) => $q->where('title', 'like', '%'.addcslashes($t, '%_').'%'))
                ->paginate(30)->withQueryString()
                ->through(fn (Document $d) => ['id' => $d->id, 'title' => $d->title, 'category' => $d->category, 'url' => $d->url(), 'mime' => $d->mime,
                    'size' => $d->size, 'scan' => $d->scan_status, 'public' => $d->is_public, 'at' => $d->created_at->toDateString()]),
            'q' => $request->query('q'),
            'maxKb' => config('hri.uploads.max_kb'),
            'accept' => '.'.implode(',.', config('hri.uploads.mimes')),
        ]);
    }

    public function store(Request $request, MalwareScanner $scanner, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:48'],
            // extension AND sniffed content type must both be on the allow-list
            'file' => ['required', 'file', 'max:'.config('hri.uploads.max_kb'), 'mimes:'.implode(',', config('hri.uploads.mimes')), 'extensions:'.implode(',', config('hri.uploads.mimes'))],
            'is_public' => ['boolean'],
        ]);
        $file = $request->file('file');
        $status = $scanner->scan($file->getRealPath());
        if ($status === 'infected') {
            $audit->log('documents.malware_blocked', null, null, ['name' => $file->getClientOriginalName()]);

            return back()->withErrors(['file' => 'The file was rejected by the malware scanner.']);
        }
        // Server-generated name; the client filename is never used on disk.
        $disk = ($data['is_public'] ?? true) ? 'public' : 'local';
        $path = $file->storeAs('documents/'.now()->format('Y/m'), bin2hex(random_bytes(16)).'.'.$file->guessExtension(), $disk);
        $doc = Document::create([
            'title' => $data['title'], 'category' => $data['category'] ?? null, 'disk' => $disk, 'path' => $path,
            'mime' => $file->getMimeType(), 'size' => $file->getSize(), 'sha256' => hash_file('sha256', $file->getRealPath()),
            'scan_status' => $status, 'is_public' => $data['is_public'] ?? true, 'uploaded_by' => $request->user()->id,
        ]);
        $audit->log('documents.uploaded', $doc, null, $doc->only(['title', 'mime', 'size', 'sha256', 'scan_status']));

        return back()->with('success', 'Document uploaded.');
    }

    public function destroy(Document $document, AuditLogger $audit): RedirectResponse
    {
        Storage::disk($document->disk)->delete($document->path);
        $audit->log('documents.deleted', $document, $document->only(['title', 'path', 'sha256']));
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
