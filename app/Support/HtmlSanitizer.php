<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Facades\File;

class HtmlSanitizer
{
    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $cachePath = storage_path('framework/cache/htmlpurifier');
        File::ensureDirectoryExists($cachePath);

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,h2,h3,h4,ul,ol,li,blockquote,a[href|title|target|rel],img[src|alt|title|width|height],span,div');
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('HTML.Nofollow', true);
        $config->set('HTML.ForbiddenElements', ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button']);
        $config->set('HTML.ForbiddenAttributes', ['onclick', 'onload', 'onerror', 'onmouseover', 'onfocus', 'style']);

        return (new HTMLPurifier($config))->purify($html);
    }
}
