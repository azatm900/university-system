
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$request = Request::capture();

register_shutdown_function(function () use ($request) {
    if ($request->is('login')) {
        $cookies = [];

        foreach (headers_list() as $header) {
            if (stripos($header, 'Set-Cookie:') === 0) {
                if (preg_match('/^Set-Cookie:\s*([^=;]+)/i', $header, $matches)) {
                    $cookies[] = $matches[1];
                }
            }
        }

        $sent = headers_sent($file, $line);

        error_log('PHP_FINAL_HEADER_DIAGNOSTIC '.json_encode([
            'method' => $request->method(),
            'cookies' => $cookies,
            'headers_sent' => $sent,
            'sent_file' => $sent ? $file : null,
            'sent_line' => $sent ? $line : null,
        ], JSON_UNESCAPED_SLASHES));
    }
});

$app->handleRequest($request);
