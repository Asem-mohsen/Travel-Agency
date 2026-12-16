<?php

use App\Support\Localized;

it('removes scripts, event handlers and javascript links from admin rich text', function () {
    $html = safe_html('<p onclick="x()">Hi <a href="javascript:alert(1)">link</a></p><script>alert(1)</script><img src="x" onerror="y()"><h2 style="color:red">Title</h2>');

    expect($html)
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('onerror')
        ->not->toContain('javascript:')
        ->not->toContain('style=')
        ->toContain('<h2>Title</h2>');
});

it('keeps ordinary formatting and safe links', function () {
    expect(safe_html('<p><strong>Bold</strong> <a href="https://example.com">site</a></p>'))
        ->toBe('<p><strong>Bold</strong> <a rel="noopener" href="https://example.com">site</a></p>');
});

it('picks the translation for the current language and falls back to English', function () {
    expect(Localized::pick(['en' => 'Hello', 'ar' => 'مرحبا'], 'ar'))->toBe('مرحبا')
        ->and(Localized::pick(['en' => 'Hello'], 'ar'))->toBe('Hello')
        ->and(Localized::pick('plain', 'ar'))->toBe('plain')
        ->and(Localized::pick(null, 'en'))->toBeNull();
});
