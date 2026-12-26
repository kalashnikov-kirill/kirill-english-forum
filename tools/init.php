<?php
// Первый запуск локальной копии. Существующие ключи, пароли и записи сохраняются.
if (PHP_SAPI !== 'cli') { exit(1); }
chdir(dirname(__DIR__));
if (PHP_VERSION_ID < 80200) { fwrite(STDERR,"PHP 8.2+ required.\n"); exit(1); }

if (!is_file('.env')) {
    $template = file_get_contents('.env.example');
    if (!is_string($template) || !str_contains($template, 'APP_KEY=')) {
        fwrite(STDERR,"Missing .env.example. Extract all files from the ZIP.\n");
        exit(1);
    }
    $contents = preg_replace('/^APP_KEY=[^\r\n]*/m', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), $template);
    $fp = fopen('.env', 'xb');
    if (!$fp || fwrite($fp, $contents) !== strlen($contents)) {
        fwrite(STDERR,"Could not create .env. Check folder permissions.\n");
        exit(1);
    }
    fclose($fp);
    echo "Created .env with a new local APP_KEY.\n";
}
$env = parse_ini_file('.env', false, INI_SCANNER_RAW);
if (!$env || empty($env['APP_KEY'])) {
    fwrite(STDERR, "No APP_KEY. Run artisan key:generate for a new installation.\n");
    exit(1);
}
if (($env['DB_CONNECTION'] ?? 'sqlite') === 'sqlite' && empty($env['DB_DATABASE']) && !is_file('database/database.sqlite')) {
    if (!touch('database/database.sqlite')) exit(1);
    echo "New SQLite file. Run artisan migrate --seed and artisan portal:admin.\n";
}
