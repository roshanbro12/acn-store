<?php
declare(strict_types=1);

function env_value(string $key, string $default = ''): string {
    static $env = null;
    if ($env === null) {
        $env = [];
        $file = dirname(__DIR__) . '/.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim(trim($v), " \"'");
            }
        }
    }
    return $env[$key] ?? (getenv($key) ?: $default);
}
define('APP_NAME', env_value('APP_NAME', 'ACN STORE'));
define('APP_URL', rtrim(env_value('APP_URL', 'http://localhost/acn-store'), '/'));
define('APP_ENV', env_value('APP_ENV', 'production'));
define('APP_DEBUG', env_value('APP_DEBUG', 'false') === 'true');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>env_value('SESSION_SECURE','false')==='true']);
    session_start();
}
