<?php
// +----------------------------------------------------------------------
// | Multi-language settings
// +----------------------------------------------------------------------

return [
    // Default language
    'default_lang'    => env('lang.default_lang', 'en-us'),
    // Allowed languages
    'allow_lang_list' => ['en-us', 'zh-cn', 'fr-fr'],
    // Query/cookie detection variable
    'detect_var'      => 'lang',
    // Persist language in cookie
    'use_cookie'      => true,
    // Language cookie name
    'cookie_var'      => 'think_lang',
    // Extended language packs
    'extend_list'     => [],
    // Accept-Language mapping
    'accept_language' => [
        'en'         => 'en-us',
        'en-us'      => 'en-us',
        'en-gb'      => 'en-us',
        'zh'         => 'zh-cn',
        'zh-cn'      => 'zh-cn',
        'zh-hans'    => 'zh-cn',
        'zh-hans-cn' => 'zh-cn',
        'fr'         => 'fr-fr',
        'fr-fr'      => 'fr-fr',
        'fr-ca'      => 'fr-fr',
    ],
    // Grouped language packs
    'allow_group'     => false,
];
