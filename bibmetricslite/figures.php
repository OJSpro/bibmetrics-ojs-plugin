<?php

/**
 * @file plugins/generic/bibmetricslite/figures.php
 *
 * The two figures with the BibMetrics mark, as HTML. Shared by all OJS versions.
 * Everything is in the page itself: no script, no cookie, no request to another server.
 */

return function (int $views, int $downloads, array $text): string {
    $e = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $figure = fn ($n, $label) => '<span class="bml-n"><strong>' . number_format($n) . '</strong> ' . $e($label) . '</span>';
    return '<div class="item bibmetrics-lite"><style>'
        . '.bibmetrics-lite a{display:inline-flex;flex-wrap:wrap;align-items:center;gap:6px 14px;max-width:100%;box-sizing:border-box;min-height:44px;padding:8px 14px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#0f172a;font-size:14px;line-height:1.4;text-decoration:none}'
        . '.bibmetrics-lite a:hover,.bibmetrics-lite a:focus{border-color:#2563eb;color:#0f172a}'
        . '.bibmetrics-lite svg{width:20px;height:20px;flex:none}.bibmetrics-lite .bml-n{white-space:nowrap}'
        . '</style><a href="https://bibmetrics.com/ojs" rel="nofollow noopener" target="_blank" title="' . $e($text['link']) . '">'
        . '<svg viewBox="10 10 80 80" role="img" aria-label="BibMetrics"><path fill="#2563EB" d="M17 44C17 24 31 15 46 15V29C36 29 30 36 30 44H46V70H17Z"/><path fill="#0D9488" d="M54 59C54 39 68 30 83 30V44C73 44 67 51 67 59H83V85H54Z"/></svg>'
        . $figure($views, $text['views']) . $figure($downloads, $text['downloads']) . '</a></div>';
};
