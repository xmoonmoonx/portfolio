<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Service/SanitizationService.php
Role: HTML sanitization service for XSS protection

Purpose:
- Sanitizes HTML from WYSIWYG editor before storage
- Whitelists safe tags and attributes, strips everything else

Primary responsibilities:
- sanitize() — clean HTML using HTMLPurifier with a strict whitelist
- sanitizeComment() — stricter cleaning for comment content

Inputs:
- Dirty HTML string — caller (handler)

Outputs:
- Clean HTML string safe for rendering with | raw

Side effects:
- filesystem (HTMLPurifier cache in /tmp)

Dependencies:
- Internal: None
- External: ezyang/htmlpurifier
@HEADER_END
*/

namespace App\Service;

class SanitizationService
{
    private \HTMLPurifier $postPurifier;
    private \HTMLPurifier $commentPurifier;

    public function __construct()
    {
        // ── Post sanitizer (permissive) ─────────────────────
        $postConfig = \HTMLPurifier_Config::createDefault();
        $postConfig->set('HTML.Allowed',
            'p,br,strong,b,em,i,u,s,a[href|title|target],ul,ol,li,' .
            'h2,h3,h4,blockquote,pre,code,hr,img[src|alt|width|height],' .
            'table,thead,tbody,tr,th,td,sub,sup'
        );
        $postConfig->set('HTML.TargetBlank', true);
        $postConfig->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $postConfig->set('Cache.SerializerPath', sys_get_temp_dir());

        $this->postPurifier = new \HTMLPurifier($postConfig);

        // ── Comment sanitizer (restrictive) ─────────────────
        $commentConfig = \HTMLPurifier_Config::createDefault();
        $commentConfig->set('HTML.Allowed',
            'p,br,strong,b,em,i,u,a[href|title],ul,ol,li,blockquote,code'
        );
        $commentConfig->set('HTML.TargetBlank', true);
        $commentConfig->set('URI.AllowedSchemes', ['http' => true, 'https' => true]);
        $commentConfig->set('Cache.SerializerPath', sys_get_temp_dir());

        $this->commentPurifier = new \HTMLPurifier($commentConfig);
    }

    /**
     * Sanitize post content (HTML from WYSIWYG).
     */
    public function sanitize(string $html): string
    {
        return $this->postPurifier->purify($html);
    }

    /**
     * Sanitize comment content (stricter whitelist).
     */
    public function sanitizeComment(string $html): string
    {
        return $this->commentPurifier->purify($html);
    }
}
