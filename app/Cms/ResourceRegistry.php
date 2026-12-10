<?php

namespace App\Cms;

use App\Models;

/**
 * Declarative description of each admin-managed content type. The generic
 * ResourceController and the Vue form renderer are both driven from here,
 * so adding a field is a one-line change reviewed in code, not in the browser.
 */
class ResourceRegistry
{
    public static function all(): array
    {
        $disc = fn () => Models\Discipline::orderBy('name')->pluck('name', 'id')->all();
        $std = fn () => Models\ComplianceStandard::orderBy('short_name')->pluck('short_name', 'id')->all();
        $aff = fn () => Models\Affiliation::orderBy('name')->limit(2000)->pluck('name', 'id')->all();

        return [
            'pages' => [
                'model' => Models\Page::class, 'label' => 'Pages', 'singular' => 'Page', 'permission' => 'content', 'workflow' => true,
                'columns' => ['title', 'path', 'locale', 'status', 'updated_at'], 'search' => ['title', 'path'], 'order' => ['path', 'asc'],
                'public_url' => fn ($m) => $m->path,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'rules' => ['required', 'string', 'max:255']],
                    'path' => ['type' => 'text', 'label' => 'URL path', 'help' => 'Keep the legacy form, e.g. /about/history/', 'rules' => ['required', 'string', 'max:255', 'regex:#^/[A-Za-z0-9_\-./~]*$#']],
                    'locale' => ['type' => 'select', 'label' => 'Language', 'options' => ['en' => 'English', 'hi' => 'हिन्दी'], 'rules' => ['required', 'in:en,hi']],
                    'summary' => ['type' => 'textarea', 'label' => 'Summary (used for search engines)', 'rules' => ['nullable', 'string', 'max:500']],
                    'layout' => ['type' => 'select', 'label' => 'Layout', 'options' => ['standard' => 'Standard (with side navigation)', 'wide' => 'Wide', 'landing' => 'Landing'], 'rules' => ['required', 'in:standard,wide,landing']],
                    'publish_at' => ['type' => 'datetime', 'label' => 'Scheduled publication', 'rules' => ['nullable', 'date']],
                    'seo' => ['type' => 'seo', 'label' => 'Search & sharing', 'rules' => ['nullable', 'array']],
                    'sections' => ['type' => 'sections', 'label' => 'Sections', 'rules' => ['present', 'array', 'max:60']],
                ],
            ],
            'news' => [
                'model' => Models\NewsItem::class, 'label' => 'News & announcements', 'singular' => 'News item', 'permission' => 'content', 'workflow' => true,
                'columns' => ['title', 'news_date', 'kind', 'status'], 'search' => ['title'], 'order' => ['news_date', 'desc'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Headline', 'rules' => ['required', 'string', 'max:255']],
                    'kind' => ['type' => 'select', 'label' => 'Type', 'options' => ['news' => 'News', 'award' => 'Award / honour', 'announcement' => 'Announcement'], 'rules' => ['required', 'in:news,award,announcement']],
                    'locale' => ['type' => 'select', 'label' => 'Language', 'options' => ['en' => 'English', 'hi' => 'हिन्दी'], 'rules' => ['required', 'in:en,hi']],
                    'news_date' => ['type' => 'date', 'label' => 'Date', 'rules' => ['required', 'date']],
                    'body' => ['type' => 'html', 'label' => 'Text', 'rules' => ['nullable', 'string', 'max:100000']],
                    'image_media_id' => ['type' => 'image', 'label' => 'Featured image', 'category' => 'news', 'rules' => ['nullable']],
                    'url' => ['type' => 'url', 'label' => 'External link', 'rules' => ['nullable', 'url:http,https', 'max:500']],
                    'is_archived' => ['type' => 'boolean', 'label' => 'Move to archive', 'rules' => ['boolean']],
                    'publish_at' => ['type' => 'datetime', 'label' => 'Scheduled publication', 'rules' => ['nullable', 'date']],
                ],
            ],
            'talks' => [
                'model' => Models\Talk::class, 'label' => 'Seminars & colloquia', 'singular' => 'Talk', 'permission' => 'content', 'workflow' => true,
                'columns' => ['talk_date', 'title', 'speaker', 'category', 'status'], 'search' => ['title', 'speaker'], 'order' => ['talk_date', 'desc'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'rules' => ['required', 'string', 'max:255']],
                    'speaker' => ['type' => 'text', 'label' => 'Speaker', 'rules' => ['required', 'string', 'max:255']],
                    'affiliation_id' => ['type' => 'select', 'label' => 'Speaker affiliation', 'options' => $aff, 'rules' => ['nullable', 'exists:affiliations,id']],
                    'category' => ['type' => 'select', 'label' => 'Series', 'options' => ['seminar' => 'Seminar', 'colloquium' => 'Colloquium', 'foundation-day' => 'Foundation Day lecture', 'triveni' => 'Triveni lecture', 'mehta' => 'Mehta lecture', 'harish-chandra' => 'Harish-Chandra lecture'], 'rules' => ['required', 'in:seminar,colloquium,foundation-day,triveni,mehta,harish-chandra']],
                    'discipline_id' => ['type' => 'select', 'label' => 'Discipline', 'options' => $disc, 'rules' => ['nullable', 'exists:disciplines,id']],
                    'subgroup' => ['type' => 'text', 'label' => 'Research group', 'rules' => ['nullable', 'string', 'max:120']],
                    'talk_date' => ['type' => 'date', 'label' => 'Date', 'rules' => ['required', 'date']],
                    'talk_time' => ['type' => 'text', 'label' => 'Time', 'rules' => ['nullable', 'string', 'max:32']],
                    'venue' => ['type' => 'text', 'label' => 'Venue', 'rules' => ['nullable', 'string', 'max:255']],
                    'image_media_id' => ['type' => 'image', 'label' => 'Poster or speaker photograph', 'category' => 'events', 'rules' => ['nullable']],
                    'abstract' => ['type' => 'html', 'label' => 'Abstract', 'rules' => ['nullable', 'string', 'max:50000']],
                ],
            ],
            'meetings' => [
                'model' => Models\Meeting::class, 'label' => 'Conferences & workshops', 'singular' => 'Meeting', 'permission' => 'content', 'workflow' => true,
                'columns' => ['start_date', 'name', 'kind', 'status'], 'search' => ['name'], 'order' => ['start_date', 'desc'],
                'fields' => [
                    'name' => ['type' => 'text', 'label' => 'Name', 'rules' => ['required', 'string', 'max:255']],
                    'name_hi' => ['type' => 'text', 'label' => 'Name (Hindi)', 'rules' => ['nullable', 'string', 'max:255']],
                    'kind' => ['type' => 'select', 'label' => 'Type', 'options' => ['school' => 'School', 'workshop' => 'Workshop', 'conference' => 'Conference', 'meeting' => 'Meeting'], 'rules' => ['required', 'in:school,workshop,conference,meeting']],
                    'scope' => ['type' => 'select', 'label' => 'Scope', 'options' => ['' => '—', 'national' => 'National', 'international' => 'International'], 'rules' => ['nullable', 'in:national,international']],
                    'start_date' => ['type' => 'date', 'label' => 'Starts', 'rules' => ['required', 'date']],
                    'end_date' => ['type' => 'date', 'label' => 'Ends', 'rules' => ['nullable', 'date', 'after_or_equal:start_date']],
                    'url' => ['type' => 'url', 'label' => 'Website', 'rules' => ['nullable', 'url:http,https', 'max:500']],
                    'image_media_id' => ['type' => 'image', 'label' => 'Poster', 'category' => 'events', 'rules' => ['nullable']],
                    'description' => ['type' => 'html', 'label' => 'Description', 'rules' => ['nullable', 'string', 'max:50000']],
                ],
            ],
            'tenders' => [
                'model' => Models\Tender::class, 'label' => 'Tenders', 'singular' => 'Tender', 'permission' => 'content', 'workflow' => true,
                'columns' => ['reference_no', 'submission_deadline', 'status'], 'search' => ['reference_no', 'description'], 'order' => ['submission_deadline', 'desc'],
                'fields' => [
                    'reference_no' => ['type' => 'text', 'label' => 'Reference number', 'rules' => ['required', 'string', 'max:120']],
                    'category' => ['type' => 'text', 'label' => 'Category', 'rules' => ['nullable', 'string', 'max:120']],
                    'description' => ['type' => 'html', 'label' => 'Description', 'rules' => ['required', 'string', 'max:50000']],
                    'file_path' => ['type' => 'url', 'label' => 'Tender document (link from Documents)', 'rules' => ['nullable', 'string', 'max:500']],
                    'submission_deadline' => ['type' => 'datetime', 'label' => 'Bid submission deadline', 'rules' => ['nullable', 'date']],
                    'extended_deadline' => ['type' => 'datetime', 'label' => 'Extended deadline', 'rules' => ['nullable', 'date']],
                    'opening_at' => ['type' => 'datetime', 'label' => 'Bid opening', 'rules' => ['nullable', 'date']],
                    'is_archived' => ['type' => 'boolean', 'label' => 'Archived', 'rules' => ['boolean']],
                ],
            ],
            'people' => [
                'model' => Models\Person::class, 'label' => 'People', 'singular' => 'Person', 'permission' => 'people', 'workflow' => false,
                'columns' => ['first_name', 'last_name', 'email', 'is_public'], 'search' => ['first_name', 'last_name', 'email', 'slug'], 'order' => ['last_name', 'asc'],
                'fields' => [
                    'first_name' => ['type' => 'text', 'label' => 'First name', 'rules' => ['required', 'string', 'max:120']],
                    'middle_name' => ['type' => 'text', 'label' => 'Middle name', 'rules' => ['nullable', 'string', 'max:120']],
                    'last_name' => ['type' => 'text', 'label' => 'Last name', 'rules' => ['nullable', 'string', 'max:120']],
                    'first_name_hi' => ['type' => 'text', 'label' => 'First name (Hindi)', 'rules' => ['nullable', 'string', 'max:120']],
                    'last_name_hi' => ['type' => 'text', 'label' => 'Last name (Hindi)', 'rules' => ['nullable', 'string', 'max:120']],
                    'slug' => ['type' => 'text', 'label' => 'Profile URL name', 'help' => 'Legacy profile address, normally the e-mail user name', 'rules' => ['required', 'regex:/^[A-Za-z0-9_\-.]+$/', 'max:120']],
                    'email' => ['type' => 'email', 'label' => 'E-mail', 'rules' => ['nullable', 'email', 'max:255']],
                    'phone_office' => ['type' => 'text', 'label' => 'Office phone', 'rules' => ['nullable', 'string', 'max:64']],
                    'room_no' => ['type' => 'text', 'label' => 'Room', 'rules' => ['nullable', 'string', 'max:32']],
                    'personal_site' => ['type' => 'url', 'label' => 'Personal website', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'orcid' => ['type' => 'text', 'label' => 'ORCID iD', 'rules' => ['nullable', 'regex:/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/']],
                    'photo_media_id' => ['type' => 'image', 'label' => 'Photograph', 'category' => 'people', 'rules' => ['nullable']],
                    'research_area' => ['type' => 'textarea', 'label' => 'Research area', 'rules' => ['nullable', 'string', 'max:5000']],
                    'biography' => ['type' => 'html', 'label' => 'Biography', 'rules' => ['nullable', 'string', 'max:50000']],
                    'is_public' => ['type' => 'boolean', 'label' => 'Show on public website', 'rules' => ['boolean']],
                ],
            ],
            'galleries' => [
                'model' => Models\Gallery::class, 'label' => 'Galleries', 'singular' => 'Gallery', 'permission' => 'content', 'workflow' => true,
                'columns' => ['title', 'slug', 'status', 'updated_at'], 'search' => ['title', 'slug'], 'order' => ['updated_at', 'desc'],
                'public_url' => fn ($m) => "/gallery/{$m->slug}/",
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'rules' => ['required', 'string', 'max:255']],
                    'slug' => ['type' => 'text', 'label' => 'Address name', 'help' => 'Appears as /gallery/<name>/', 'rules' => ['required', 'regex:/^[a-z0-9\-]+$/', 'max:120']],
                    'description' => ['type' => 'html', 'label' => 'Introduction', 'rules' => ['nullable', 'string', 'max:20000']],
                    'items' => ['type' => 'gallery', 'label' => 'Images', 'category' => 'galleries', 'rules' => ['present', 'array', 'max:200']],
                    'publish_at' => ['type' => 'datetime', 'label' => 'Scheduled publication', 'rules' => ['nullable', 'date']],
                ],
            ],
            'publications' => [
                'model' => Models\Publication::class, 'label' => 'Publications', 'singular' => 'Publication', 'permission' => 'publications', 'workflow' => false,
                'columns' => ['year', 'title', 'journal', 'kind'], 'search' => ['title', 'journal', 'arxiv_id', 'other_authors'], 'order' => ['year', 'desc'],
                'fields' => [
                    'title' => ['type' => 'textarea', 'label' => 'Title', 'rules' => ['required', 'string', 'max:2000']],
                    'other_authors' => ['type' => 'text', 'label' => 'Authors (as printed)', 'rules' => ['nullable', 'string', 'max:2000']],
                    'journal' => ['type' => 'text', 'label' => 'Journal / venue', 'rules' => ['nullable', 'string', 'max:255']],
                    'year' => ['type' => 'number', 'label' => 'Year', 'rules' => ['nullable', 'integer', 'between:1975,2100']],
                    'kind' => ['type' => 'select', 'label' => 'Status', 'options' => Models\Publication::KINDS, 'rules' => ['required', 'in:'.implode(',', array_keys(Models\Publication::KINDS))]],
                    'discipline_id' => ['type' => 'select', 'label' => 'Discipline', 'options' => $disc, 'rules' => ['nullable', 'exists:disciplines,id']],
                    'arxiv_id' => ['type' => 'text', 'label' => 'arXiv identifier', 'rules' => ['nullable', 'string', 'max:64']],
                    'doi' => ['type' => 'text', 'label' => 'DOI', 'rules' => ['nullable', 'string', 'max:128']],
                    'url' => ['type' => 'url', 'label' => 'Link', 'rules' => ['nullable', 'url:http,https', 'max:500']],
                ],
            ],
            'redirects' => [
                'model' => Models\Redirect::class, 'label' => 'Redirects', 'singular' => 'Redirect', 'permission' => 'redirects', 'workflow' => false,
                'columns' => ['from_path', 'to_url', 'status_code', 'hits'], 'search' => ['from_path', 'to_url'], 'order' => ['from_path', 'asc'],
                'fields' => [
                    'from_path' => ['type' => 'text', 'label' => 'Old path', 'rules' => ['required', 'string', 'max:255', 'regex:#^/#']],
                    'to_url' => ['type' => 'text', 'label' => 'New address', 'rules' => ['required', 'string', 'max:500', 'regex:#^(/(?!/)|https://)#']],
                    'status_code' => ['type' => 'select', 'label' => 'Type', 'options' => ['301' => 'Permanent (301)', '302' => 'Temporary (302)', '410' => 'Gone (410)'], 'rules' => ['required', 'in:301,302,410']],
                ],
            ],
            'compliance' => [
                'model' => Models\ComplianceRecord::class, 'label' => 'Compliance findings & actions', 'singular' => 'Finding / corrective action', 'permission' => 'compliance', 'workflow' => false,
                'columns' => ['category', 'title', 'status', 'severity', 'due_on'], 'search' => ['title', 'reference'], 'order' => ['created_at', 'desc'],
                'fields' => [
                    'category' => ['type' => 'select', 'label' => 'Category', 'options' => Models\ComplianceRecord::CATEGORIES, 'rules' => ['required', 'in:'.implode(',', array_keys(Models\ComplianceRecord::CATEGORIES))]],
                    'standard_id' => ['type' => 'select', 'label' => 'Related standard', 'options' => $std, 'rules' => ['nullable', 'exists:compliance_standards,id']],
                    'title' => ['type' => 'text', 'label' => 'Title', 'rules' => ['required', 'string', 'max:255']],
                    'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['open' => 'Open', 'in_progress' => 'In progress', 'closed' => 'Closed', 'accepted_risk' => 'Risk accepted'], 'rules' => ['required', 'in:open,in_progress,closed,accepted_risk']],
                    'severity' => ['type' => 'select', 'label' => 'Severity', 'options' => ['' => '—', 'critical' => 'Critical', 'high' => 'High', 'medium' => 'Medium', 'low' => 'Low', 'info' => 'Informational'], 'rules' => ['nullable', 'in:critical,high,medium,low,info']],
                    'performed_on' => ['type' => 'date', 'label' => 'Performed / occurred on', 'rules' => ['nullable', 'date']],
                    'due_on' => ['type' => 'date', 'label' => 'Remediation due', 'rules' => ['nullable', 'date']],
                    'closed_on' => ['type' => 'date', 'label' => 'Closed on', 'rules' => ['nullable', 'date']],
                    'responsible_officer' => ['type' => 'text', 'label' => 'Responsible officer', 'rules' => ['nullable', 'string', 'max:255']],
                    'reference' => ['type' => 'text', 'label' => 'Reference (report no., CERT-In ticket)', 'rules' => ['nullable', 'string', 'max:255']],
                    'summary' => ['type' => 'textarea', 'label' => 'Summary / finding', 'rules' => ['nullable', 'string', 'max:20000']],
                    'corrective_action' => ['type' => 'textarea', 'label' => 'Corrective action', 'rules' => ['nullable', 'string', 'max:20000']],
                ],
            ],
        ];
    }

    public static function get(string $key): array
    {
        return self::all()[$key] ?? abort(404);
    }

    /** Permission names for a resource and ability (view|edit|delete). */
    public static function permission(array $def, string $ability): string
    {
        return $def['permission'] === 'content' ? "content.$ability" : $def['permission'].'.manage';
    }
}
