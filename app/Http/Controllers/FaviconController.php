<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class FaviconController extends Controller
{
    public function __invoke(): Response
    {
        $initials = Str::upper(Str::substr(trim((string) Setting::value('site_initials')), 0, 4))
            ?: Setting::DEFAULTS['site_initials'];

        $label = e($initials);
        // Size the glyphs instead of stretching them: textLength distorts letterforms,
        // and that distortion is the first thing that shows at 16px.
        $fontSize = [1 => 19, 2 => 15.5, 3 => 11.5, 4 => 9][Str::length($initials)] ?? 15.5;
        $tracking = Str::length($initials) > 1 ? '-0.5' : '0';

        $svg = <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" role="img" aria-label="{$label}">
                <defs>
                    <linearGradient id="brand" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#7c68ff"/>
                        <stop offset="1" stop-color="#1e9df1"/>
                    </linearGradient>
                    <linearGradient id="sheen" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#ffffff" stop-opacity=".26"/>
                        <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <rect width="32" height="32" rx="10" fill="url(#brand)"/>
                <rect width="32" height="16" rx="10" fill="url(#sheen)"/>
                <text x="16" y="17" text-anchor="middle" dominant-baseline="central" letter-spacing="{$tracking}" font-family="system-ui,-apple-system,'Segoe UI',Arial,sans-serif" font-size="{$fontSize}" font-weight="700" fill="#ffffff">{$label}</text>
            </svg>
            SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
