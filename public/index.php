<?php
declare(strict_types=1);

require dirname(__DIR__) . '/config/app.php';

try {
    (new Router())->dispatch();
} catch (Throwable $error) {
    logError($error);
    http_response_code(500);
    $safeMessage = __('errors.database');
    if (APP_ENV === 'local') {
        $safeMessage .= ' ' . e($error->getMessage());
    }
    echo '<!doctype html><html lang="' . e(getCurrentLanguage()) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Error · ' . e(APP_NAME) . '</title><link rel="stylesheet" href="' . e(asset('assets/css/variables.css')) . '"><link rel="stylesheet" href="' . e(asset('assets/css/style.css')) . '"></head><body><main class="error-boundary"><h1>' . e($safeMessage) . '</h1><a href="' . e(url('home')) . '">' . e(__('errors.back_home')) . '</a></main></body></html>';
}
