<?php

return [
    'tempDir' => sys_get_temp_dir(),

    'fontDir' => base_path('vendor/omaralalwi/gpdf/assets/fonts'),
    'fontCache' => storage_path('fonts'),

    'defaultFont' => 'cairo',
    'fontHeightRatio' => 1.1,
    'isFontSubsettingEnabled' => true,

    'chroot' => [
        base_path(),
    ],

    'convert_entities' => true,
    'allowedProtocols' => ['file://'],

    'storage_path' => storage_path('app'),

    'defaultMediaType' => 'application/pdf',
    'defaultPaperSize' => 'A4',
    'defaultPaperOrientation' => 'portrait',
    'dpi' => 150,

    'enable_php' => false,
    'isPhpEnabled' => false,
    'isRemoteEnabled' => false,
    'allowedRemoteHosts' => [],
    'isJavascriptEnabled' => false,
    'isHtml5ParserEnabled' => true,

    'debugPng' => false,
    'debugKeepTemp' => false,
    'debugCss' => false,
    'debugLayout' => false,
    'debugLayoutLines' => false,
    'debugLayoutBlocks' => false,
    'debugLayoutInline' => false,
    'debugLayoutPaddingBox' => false,

    'pdfBackend' => 'DPDF',
];

