<?php

namespace App\Support;

use App\Models\Setting;
use Throwable;

/** The official emblem shown in the site header, JSON-LD and social cards. Null = built-in placeholder monogram. */
class Emblem
{
    public const KEY = 'branding.emblem';

    public const HISTORY_KEY = 'branding.emblem_history';

    /** @return array{url:string,alt:string,width:int,height:int,path:string,uploaded_at:string}|null */
    public static function current(): ?array
    {
        try {
            return Setting::get(self::KEY);
        } catch (Throwable) {
            return null; // e.g. settings table not migrated yet
        }
    }

    public static function absoluteUrl(): string
    {
        $e = self::current();

        return $e ? url($e['url']) : rtrim(config('app.url'), '/').'/images/hri-logo.png';
    }
}
