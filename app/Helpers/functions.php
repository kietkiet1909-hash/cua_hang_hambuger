<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function inputString(array $source, string $key, string $default = ''): string
{
    return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : $default;
}

function inputInt(array $source, string $key, int $default = 0): int
{
    $value = filter_var(inputString($source, $key), FILTER_VALIDATE_INT);
    return $value === false ? $default : $value;
}

function url(string $route = 'home', array $params = []): string
{
    $query = array_merge(['r' => $route], $params);
    return BASE_URL . '/index.php?' . http_build_query($query);
}

function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $submitted = inputString($_POST, '_csrf');
    if ($submitted === '' || !hash_equals(csrfToken(), $submitted)) {
        http_response_code(419);
        exit('Request expired. Please go back and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function takeFlashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function money(float|int|string $amount): string
{
    if (class_exists(NumberFormatter::class)) {
        $locales = ['vi' => 'vi_VN', 'en' => 'en_US', 'ja' => 'ja_JP'];
        $formatter = new NumberFormatter($locales[getCurrentLanguage()] ?? 'vi_VN', NumberFormatter::CURRENCY);
        $formatted = $formatter->formatCurrency((float)$amount, 'VND');
        if ($formatted !== false) {
            return $formatted;
        }
    }
    $separator = getCurrentLanguage() === 'en' || getCurrentLanguage() === 'ja' ? [',', '.'] : ['.', ','];
    return number_format((float)$amount, 0, $separator[1], $separator[0]) . ' ₫';
}

function moneyHtml(float|int|string $amount): string
{
    $number = (float)$amount;
    $value = rtrim(rtrim(sprintf('%.2F', $number), '0'), '.');
    return '<data value="' . e($value) . '" data-format-money>' . e(money($number)) . '</data>';
}

function formatDateTime(string $value): string
{
    $timestamp = strtotime($value);
    if ($timestamp === false) {
        return '';
    }
    if (class_exists(IntlDateFormatter::class)) {
        $locales = ['vi' => 'vi_VN', 'en' => 'en_US', 'ja' => 'ja_JP'];
        $formatter = new IntlDateFormatter(
            $locales[getCurrentLanguage()] ?? 'vi_VN',
            IntlDateFormatter::MEDIUM,
            IntlDateFormatter::SHORT,
            date_default_timezone_get()
        );
        $formatted = $formatter->format($timestamp);
        if ($formatted !== false) {
            return $formatted;
        }
    }
    if (getCurrentLanguage() === 'en') {
        return date('M j, Y, g:i A', $timestamp);
    }
    if (getCurrentLanguage() === 'ja') {
        return date('Y年m月d日 H:i', $timestamp);
    }
    return date('d/m/Y H:i', $timestamp);
}

function redirectBack(string $fallback = 'home'): never
{
    $return = inputString($_POST, 'return');
    $parsed = $return !== '' ? parse_url($return) : false;
    $expectedPath = BASE_URL . '/index.php';
    if ($parsed !== false && !isset($parsed['scheme']) && !isset($parsed['host']) &&
        ($parsed['path'] ?? '') === $expectedPath &&
        !str_contains($return, '\\') && !preg_match('/[\r\n\x00-\x1F]/', $return)) {
        header('Location: ' . $return, true, 303);
        exit;
    }
    header('Location: ' . url($fallback), true, 303);
    exit;
}

function logError(Throwable $error): void
{
    $logDir = ROOT_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0750, true);
    }
    error_log(date('[Y-m-d H:i:s] ') . $error . PHP_EOL, 3, $logDir . '/app.log');
}
