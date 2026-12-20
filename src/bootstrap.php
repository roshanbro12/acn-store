<?php
declare(strict_types=1);

// Minimal autoloader + .env loader (no Composer needed).
spl_autoload_register(static function (string $class): void {
    $prefix = 'Acn\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $v = trim(preg_replace('/\s+#.*$/', '', $v), " \t\"'");
        putenv(trim($k) . '=' . $v);
    }
}

function acn_pdo(): PDO
{
    return new PDO((string)getenv('DB_DSN'), (string)getenv('DB_USER'), (string)getenv('DB_PASS'));
}
