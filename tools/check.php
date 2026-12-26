<?php
if (PHP_SAPI !== 'cli') { exit(1); }
chdir(dirname(__DIR__));
$ok = true;
function checkPortalItem($success, $title) {
    global $ok;
    echo ($success ? '[OK] ' : '[FAIL] ').$title.PHP_EOL;
    $ok = $ok && $success;
}
checkPortalItem(PHP_VERSION_ID >= 80200, 'PHP '.PHP_VERSION.' (8.2+)');
echo 'php.ini: '.(php_ini_loaded_file() ?: '(none)').PHP_EOL;
$env = is_file('.env') ? (parse_ini_file('.env',false,INI_SCANNER_RAW) ?: []) : [];
checkPortalItem(!empty($env['APP_KEY']), 'Local .env and APP_KEY');
$driver = $env['DB_CONNECTION'] ?? 'sqlite';
$required = ['ctype','dom','fileinfo','filter','hash','iconv','json','libxml','mbstring','openssl','pcre','PDO','session','tokenizer','xml'];
$required[] = in_array($driver,['mysql','mariadb'],true) ? 'pdo_mysql' : 'pdo_sqlite';
$missing = array_filter($required, fn($ext)=>!extension_loaded($ext));
checkPortalItem(!$missing, 'Extensions'.($missing ? ' missing: '.implode(', ', $missing) : ' including '.end($required)));
foreach (['vendor/autoload.php','vendor/laravel/framework/src/Illuminate/Foundation/Application.php','public/vendor/laravel-admin/laravel-admin/laravel-admin.js','public/assets/london.svg','public/assets/styles.css','public/assets/logo.svg','public/assets/icons.svg','public/assets/app.js','public/assets/avatars/1.svg','resources/views/topics/show.blade.php','public/index.php','resources/views/home.blade.php'] as $file) {
    checkPortalItem(is_file($file), $file);
}
foreach (['storage/framework/views','storage/framework/cache','storage/logs','bootstrap/cache'] as $dir) {
    checkPortalItem(is_dir($dir) && is_writable($dir), $dir.' writable');
}
if ($driver === 'sqlite') {
    $file = $env['DB_DATABASE'] ?? 'database/database.sqlite';
    checkPortalItem(is_file($file) && is_writable($file) && is_writable(dirname($file)), 'SQLite file and folder writable');
}
if (!$ok) { fwrite(STDERR,"Check failed. See README.md.\n"); exit(1); }
try {
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo 'Laravel '.$app->version().PHP_EOL;
    $connection=Illuminate\Support\Facades\DB::connection();
    echo 'DB: '.$connection->getDriverName().' '.$connection->getDatabaseName().PHP_EOL;
    foreach (['topics','replies','users','bookmarks','reply_likes','admin_users'] as $table) {
        echo $table.': '.$connection->table($table)->count().PHP_EOL;
    }
    checkPortalItem($connection->table('admin_users')->where('username','admin')->exists(), 'Admin account');
    if (!$ok) { fwrite(STDERR,"Run artisan portal:admin.\n"); exit(1); }
} catch (Throwable $e) {
    fwrite(STDERR, 'Database or bootstrap error: '.$e->getMessage().PHP_EOL);
    exit(1);
}
echo "READY".PHP_EOL;
