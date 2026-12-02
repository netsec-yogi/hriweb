<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as Engine;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Allow-list HTML cleaning for every rich-text field that editors (or the legacy importer) supply.
 * Scripts, event handlers, javascript: URLs, iframes, forms and styles are removed.
 */
class HtmlSanitizer
{
    private Engine $engine;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->allowElement('a', ['href', 'title', 'target', 'rel'])
            ->allowElement('img', ['src', 'alt', 'width', 'height', 'loading'])
            ->allowElement('table', ['summary'])
            ->allowElement('th', ['scope', 'colspan', 'rowspan'])
            ->allowElement('td', ['colspan', 'rowspan'])
            ->blockElement('font')->blockElement('center')->blockElement('span')
            ->dropElement('marquee')->dropElement('style')->dropElement('script')
            ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
            ->allowMediaSchemes(['https', 'http'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->withMaxInputLength(500_000);
        $this->engine = new Engine($config);
    }

    public function clean(?string $html): string
    {
        return $html === null ? '' : trim($this->engine->sanitize($html));
    }
}
