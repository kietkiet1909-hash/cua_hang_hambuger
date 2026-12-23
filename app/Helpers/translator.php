<?php
declare(strict_types=1);

function getAvailableLanguages(): array
{
    return ['vi' => 'Tiếng Việt', 'en' => 'English', 'ja' => '日本語'];
}

function configureLanguage(): void
{
    $available = getAvailableLanguages();
    $selected = $_COOKIE['site_language'] ?? null;
    $requestedLanguage = inputString($_GET, 'lang');
    if ($requestedLanguage !== '' && isset($available[$requestedLanguage])) {
        $selected = $requestedLanguage;
    }
    if (!isset($available[$selected ?? ''])) {
        $accountLanguage = currentUser()['language'] ?? null;
        if (isset($available[$accountLanguage ?? ''])) {
            $selected = $accountLanguage;
        } else {
            $browser = null;
            foreach (explode(',', (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $preference) {
                $candidate = strtolower(substr(trim($preference), 0, 2));
                if (isset($available[$candidate])) {
                    $browser = $candidate;
                    break;
                }
            }
            $selected = $browser ?? 'vi';
        }
    }
    $GLOBALS['current_language'] = $selected;
    $file = ROOT_PATH . '/languages/' . $selected . '.php';
    $GLOBALS['translations'] = require $file;
    $GLOBALS['fallback_translations'] = require ROOT_PATH . '/languages/vi.php';
}

function getCurrentLanguage(): string
{
    return $GLOBALS['current_language'] ?? 'vi';
}

function setLanguage(string $lang): bool
{
    if (!isset(getAvailableLanguages()[$lang])) {
        return false;
    }
    $GLOBALS['current_language'] = $lang;
    $GLOBALS['translations'] = require ROOT_PATH . '/languages/' . $lang . '.php';
    setcookie('site_language', $lang, [
        'expires' => time() + 31536000,
        'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['site_language'] = $lang;
    return true;
}

function __(string $key, array $params = []): string
{
    $text = $GLOBALS['translations'][$key] ?? $GLOBALS['fallback_translations'][$key] ?? $key;
    foreach ($params as $name => $value) {
        $text = str_replace(':' . $name, (string)$value, $text);
    }
    return $text;
}
