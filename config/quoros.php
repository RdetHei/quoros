<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas Permintaan Halaman Baca
    |--------------------------------------------------------------------------
    |
    | Jumlah maksimum permintaan halaman baca chapter per menit untuk satu IP.
    | Dipakai oleh RateLimiter "chapter-read" di AppServiceProvider.
    | Nilai ini dibaca lewat config() (bukan env()) supaya tetap benar ketika
    | konfigurasi di-cache di production.
    |
    */

    'chapter_read_per_minute' => (int) env('CHAPTER_READ_PER_MINUTE', 45),

    /*
    |--------------------------------------------------------------------------
    | Bahasa Terjemahan Tersedia
    |--------------------------------------------------------------------------
    |
    | Daftar bahasa yang ditawarkan widget terjemahan (OneTag Translate) dan
    | pemilih bahasa di panel pengaturan pembaca. Kode mengikuti standar
    | Google Translate (mis. "zh-CN"). Bahasa sumber halaman (default) tidak
    | perlu didaftarkan di sini.
    |
    */

    'translate_languages' => [
        ['code' => 'en', 'label' => 'English'],
        ['code' => 'id', 'label' => 'Bahasa Indonesia'],
        ['code' => 'af', 'label' => 'Afrikaans'],
        ['code' => 'sq', 'label' => 'Shqip'],
        ['code' => 'am', 'label' => 'አማርኛ'],
        ['code' => 'ar', 'label' => 'العربية'],
        ['code' => 'hy', 'label' => 'Հայերեն'],
        ['code' => 'az', 'label' => 'Azərbaycan dili'],
        ['code' => 'eu', 'label' => 'Euskara'],
        ['code' => 'be', 'label' => 'Беларуская'],
        ['code' => 'bn', 'label' => 'বাংলা'],
        ['code' => 'bs', 'label' => 'Bosanski'],
        ['code' => 'bg', 'label' => 'Български'],
        ['code' => 'ca', 'label' => 'Català'],
        ['code' => 'ceb', 'label' => 'Cebuano'],
        ['code' => 'ny', 'label' => 'Chichewa'],
        ['code' => 'zh-CN', 'label' => '简体中文'],
        ['code' => 'zh-TW', 'label' => '繁體中文'],
        ['code' => 'co', 'label' => 'Corsu'],
        ['code' => 'hr', 'label' => 'Hrvatski'],
        ['code' => 'cs', 'label' => 'Čeština'],
        ['code' => 'da', 'label' => 'Dansk'],
        ['code' => 'nl', 'label' => 'Nederlands'],
        ['code' => 'eo', 'label' => 'Esperanto'],
        ['code' => 'et', 'label' => 'Eesti'],
        ['code' => 'tl', 'label' => 'Filipino'],
        ['code' => 'fi', 'label' => 'Suomi'],
        ['code' => 'fr', 'label' => 'Français'],
        ['code' => 'fy', 'label' => 'Frysk'],
        ['code' => 'gl', 'label' => 'Galego'],
        ['code' => 'ka', 'label' => 'ქართული'],
        ['code' => 'de', 'label' => 'Deutsch'],
        ['code' => 'el', 'label' => 'Ελληνικά'],
        ['code' => 'gu', 'label' => 'ગુજરાતી'],
        ['code' => 'ht', 'label' => 'Kreyòl ayisyen'],
        ['code' => 'ha', 'label' => 'Hausa'],
        ['code' => 'haw', 'label' => 'ʻŌlelo Hawaiʻi'],
        ['code' => 'he', 'label' => 'עברית'],
        ['code' => 'hi', 'label' => 'हिन्दी'],
        ['code' => 'hmn', 'label' => 'Hmoob'],
        ['code' => 'hu', 'label' => 'Magyar'],
        ['code' => 'is', 'label' => 'Íslenska'],
        ['code' => 'ig', 'label' => 'Igbo'],
        ['code' => 'ga', 'label' => 'Gaeilge'],
        ['code' => 'it', 'label' => 'Italiano'],
        ['code' => 'ja', 'label' => '日本語'],
        ['code' => 'jw', 'label' => 'Jawa'],
        ['code' => 'kn', 'label' => 'ಕನ್ನಡ'],
        ['code' => 'kk', 'label' => 'Қазақ тілі'],
        ['code' => 'km', 'label' => 'ខ្មែរ'],
        ['code' => 'rw', 'label' => 'Kinyarwanda'],
        ['code' => 'ko', 'label' => '한국어'],
        ['code' => 'ku', 'label' => 'Kurdî'],
        ['code' => 'ky', 'label' => 'Кыргызча'],
        ['code' => 'lo', 'label' => 'ລາວ'],
        ['code' => 'la', 'label' => 'Latina'],
        ['code' => 'lv', 'label' => 'Latviešu'],
        ['code' => 'lt', 'label' => 'Lietuvių'],
        ['code' => 'lb', 'label' => 'Lëtzebuergesch'],
        ['code' => 'mk', 'label' => 'Македонски'],
        ['code' => 'mg', 'label' => 'Malagasy'],
        ['code' => 'ms', 'label' => 'Bahasa Melayu'],
        ['code' => 'ml', 'label' => 'മലയാളം'],
        ['code' => 'mt', 'label' => 'Malti'],
        ['code' => 'mi', 'label' => 'Māori'],
        ['code' => 'mr', 'label' => 'मराठी'],
        ['code' => 'mn', 'label' => 'Монгол'],
        ['code' => 'my', 'label' => 'မြန်မာ'],
        ['code' => 'ne', 'label' => 'नेपाली'],
        ['code' => 'no', 'label' => 'Norsk'],
        ['code' => 'or', 'label' => 'ଓଡ଼ିଆ'],
        ['code' => 'ps', 'label' => 'پښتو'],
        ['code' => 'fa', 'label' => 'فارسی'],
        ['code' => 'pl', 'label' => 'Polski'],
        ['code' => 'pt', 'label' => 'Português'],
        ['code' => 'pa', 'label' => 'ਪੰਜਾਬੀ'],
        ['code' => 'ro', 'label' => 'Română'],
        ['code' => 'ru', 'label' => 'Русский'],
        ['code' => 'sm', 'label' => 'Gagana Samoa'],
        ['code' => 'gd', 'label' => 'Gàidhlig'],
        ['code' => 'sr', 'label' => 'Српски'],
        ['code' => 'st', 'label' => 'Sesotho'],
        ['code' => 'sn', 'label' => 'Shona'],
        ['code' => 'sd', 'label' => 'سنڌي'],
        ['code' => 'si', 'label' => 'සිංහල'],
        ['code' => 'sk', 'label' => 'Slovenčina'],
        ['code' => 'sl', 'label' => 'Slovenščina'],
        ['code' => 'so', 'label' => 'Soomaali'],
        ['code' => 'es', 'label' => 'Español'],
        ['code' => 'su', 'label' => 'Basa Sunda'],
        ['code' => 'sw', 'label' => 'Kiswahili'],
        ['code' => 'sv', 'label' => 'Svenska'],
        ['code' => 'tg', 'label' => 'Тоҷикӣ'],
        ['code' => 'ta', 'label' => 'தமிழ்'],
        ['code' => 'tt', 'label' => 'Татарча'],
        ['code' => 'te', 'label' => 'తెలుగు'],
        ['code' => 'th', 'label' => 'ไทย'],
        ['code' => 'tr', 'label' => 'Türkçe'],
        ['code' => 'tk', 'label' => 'Türkmen'],
        ['code' => 'uk', 'label' => 'Українська'],
        ['code' => 'ur', 'label' => 'اردو'],
        ['code' => 'ug', 'label' => 'ئۇيغۇرچە'],
        ['code' => 'uz', 'label' => 'Oʻzbek'],
        ['code' => 'vi', 'label' => 'Tiếng Việt'],
        ['code' => 'cy', 'label' => 'Cymraeg'],
        ['code' => 'xh', 'label' => 'isiXhosa'],
        ['code' => 'yi', 'label' => 'ייִדיש'],
        ['code' => 'yo', 'label' => 'Yorùbá'],
        ['code' => 'zu', 'label' => 'isiZulu'],
    ],

];
