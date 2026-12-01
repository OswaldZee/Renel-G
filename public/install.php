<?php

declare(strict_types=1);
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

ini_set('display_errors', '0');
error_reporting(E_ALL);

$basePath = dirname(__DIR__);
$envPath = $basePath.'/.env';
$lockPath = $basePath.'/storage/app/installation.lock';
$lockStatus = is_file($lockPath) ? trim((string) file_get_contents($lockPath)) : '';
$failedAttempt = $lockStatus === 'failed'
    || preg_match('/^(?:failed|installing):[a-f0-9]{64}$/', $lockStatus) === 1;

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

function installEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function installEnvQuote(string $value): string
{
    return '"'.str_replace(['\\', '"', "\r", "\n"], ['\\\\', '\\"', '\\r', '\\n'], $value).'"';
}

function saveInstallLock($handle, string $status): void
{
    if (! ftruncate($handle, 0) || ! rewind($handle) || fwrite($handle, $status) === false || ! fflush($handle)) {
        throw new RuntimeException('Could not update the installation lock.');
    }
}

function writeProductionEnvironment(string $examplePath, string $envPath, array $values): void
{
    $template = file_get_contents($examplePath);
    if ($template === false) {
        throw new RuntimeException('The environment template is missing.');
    }

    $pending = $values;
    $lines = preg_split('/\r\n|\r|\n/', $template);
    foreach ($lines as &$line) {
        if (preg_match('/^\s*#?\s*([A-Z][A-Z0-9_]*)\s*=/', $line, $matches) && array_key_exists($matches[1], $pending)) {
            $line = $matches[1].'='.$pending[$matches[1]];
            unset($pending[$matches[1]]);
        }
    }
    unset($line);

    foreach ($pending as $key => $value) {
        $lines[] = $key.'='.$value;
    }

    $content = implode(PHP_EOL, $lines).PHP_EOL;
    $temporaryPath = $envPath.'.installing';
    if (file_put_contents($temporaryPath, $content, LOCK_EX) === false || ! rename($temporaryPath, $envPath)) {
        if (is_file($temporaryPath)) {
            unlink($temporaryPath);
        }
        throw new RuntimeException('Could not write the production environment file.');
    }
    if (! chmod($envPath, 0600)) {
        throw new RuntimeException('Could not protect the production environment file.');
    }
}

function appendInstallLog(string $basePath, Throwable $error): void
{
    $message = '['.date(DATE_ATOM).'] '.$error::class.': '.$error->getMessage().PHP_EOL;
    $written = file_put_contents($basePath.'/storage/logs/installer.log', $message, FILE_APPEND | LOCK_EX);
    if ($written === false) {
        error_log('[Renel installer] '.$message);
    }
}

function renderInstaller(array $checks, array $errors, array $values, string $csrf, bool $complete, ?string $warning, bool $installed, bool $blocked): void
{
    $allReady = ! in_array(false, $checks, true);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex,nofollow">
        <title>Renel Foundation setup</title>
        <style>
            :root{font-family:Arial,sans-serif;color:#333;background:#f5f5f5}*{box-sizing:border-box}body{margin:0;padding:32px 16px}.wrap{max-width:760px;margin:auto}.brand{color:#815b14;font-size:13px;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.card{margin-top:16px;padding:clamp(22px,5vw,40px);border:1px solid #e5e5e5;border-radius:20px;background:#fff;box-shadow:0 20px 55px -45px #333}h1{margin:8px 0 12px;color:#333;font-size:clamp(28px,5vw,40px)}p{line-height:1.6;color:#656565}.steps{padding:16px 20px;background:#fff7ed;border-radius:12px}.checks{margin:20px 0;padding:0;list-style:none}.checks li{margin:9px 0}.ok{color:#276749}.bad,.error{color:#9b2c2c}.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.field{margin:14px 0}label{display:block;margin-bottom:6px;font-size:13px;font-weight:700}input{width:100%;padding:12px;border:1px solid #ccc;border-radius:9px;font:inherit}input:focus{outline:3px solid #ffdab5;border-color:#a65300}button,.button{display:inline-block;margin-top:16px;padding:13px 20px;border:0;border-radius:999px;background:#ff8a00;color:#111;font-weight:700;text-decoration:none;cursor:pointer}button:disabled{opacity:.5;cursor:not-allowed}.errorbox,.notice{margin:16px 0;padding:14px 16px;border-radius:10px;background:#fff1f0;color:#8a1f11}.notice{background:#fff7ed;color:#6b4610}.small{font-size:13px;color:#777}.success{padding:16px;border-radius:10px;background:#edf7ed;color:#22543d}@media(max-width:600px){.grid{grid-template-columns:1fr}}
        </style>
    </head>
    <body>
    <main class="wrap">
        <div class="brand">Renel Ghana Foundation</div>
        <section class="card">
            <?php if ($complete) { ?>
                <h1>Setup complete</h1>
                <p class="success">Your website and first administrator account are ready.</p>
                <?php if ($warning) { ?><p class="notice"><?= installEscape($warning) ?></p><?php } ?>
                <a class="button" href="/admin/login">Sign in to your website</a>
                <p class="small">For extra security, remove <code>public/install.php</code> in cPanel File Manager after setup. The installation lock prevents the wizard from running again.</p>
            <?php } elseif ($installed) { ?>
                <h1>This website is already set up</h1>
                <p>The installation wizard is locked. Sign in to manage your website.</p>
                <a class="button" href="/admin/login">Go to sign in</a>
            <?php } elseif ($blocked) { ?>
                <h1>Setup is protected</h1>
                <p>An existing <code>.env</code> file was found. To protect the current website, the installer will not overwrite it.</p>
                <p class="small">If setup failed earlier, reload the wizard and correct the reported issue. Otherwise, contact your hosting provider or site administrator.</p>
            <?php } else { ?>
                <h1>Let’s get your website online</h1>
                <p>Follow the two quick preparation steps, then enter the database and administrator details below. All required PHP dependencies and compiled website assets are already included; you do not need Composer, Node.js, or terminal commands.</p>
                <div class="steps"><strong>Before you start</strong><br>1. In cPanel, create a MySQL database and database user using <em>MySQL Database Wizard</em>, and grant the user all privileges.<br>2. Set your domain’s document root to this package’s <code>public</code> folder.</div>
                <ul class="checks">
                    <?php foreach ($checks as $label => $ok) { ?>
                        <li class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? '&#10003;' : '&#10007;' ?> <?= installEscape($label) ?></li>
                    <?php } ?>
                </ul>
                <?php if ($errors) { ?>
                    <div class="errorbox"><?php foreach ($errors as $error) { ?><div><?= installEscape($error) ?></div><?php } ?></div>
                <?php } ?>
                <?php if (! $allReady) { ?>
                    <p class="error">Please ask your hosting provider to enable the failed requirements above before continuing.</p>
                <?php } ?>
                <form method="post" autocomplete="off">
                    <input type="hidden" name="csrf" value="<?= installEscape($csrf) ?>">
                    <h2>Website and database</h2>
                    <div class="field"><label for="app_url">Website address</label><input id="app_url" name="app_url" type="url" required placeholder="https://yourdomain.com" value="<?= installEscape($values['app_url']) ?>"></div>
                    <div class="grid">
                        <div class="field"><label for="db_host">Database host</label><input id="db_host" name="db_host" required value="<?= installEscape($values['db_host']) ?>"></div>
                        <div class="field"><label for="db_port">Database port</label><input id="db_port" name="db_port" type="number" min="1" max="65535" required value="<?= installEscape($values['db_port']) ?>"></div>
                        <div class="field"><label for="db_name">Database name</label><input id="db_name" name="db_name" required value="<?= installEscape($values['db_name']) ?>"></div>
                        <div class="field"><label for="db_user">Database username</label><input id="db_user" name="db_user" required value="<?= installEscape($values['db_user']) ?>"></div>
                    </div>
                    <div class="field"><label for="db_password">Database password</label><input id="db_password" name="db_password" type="password" required autocomplete="new-password"></div>
                    <h2>First administrator</h2>
                    <div class="grid">
                        <div class="field"><label for="admin_name">Your name</label><input id="admin_name" name="admin_name" required maxlength="150" value="<?= installEscape($values['admin_name']) ?>"></div>
                        <div class="field"><label for="admin_email">Email address</label><input id="admin_email" name="admin_email" type="email" required maxlength="190" value="<?= installEscape($values['admin_email']) ?>"></div>
                    </div>
                    <div class="grid">
                        <div class="field"><label for="admin_password">Password (at least 12 characters)</label><input id="admin_password" name="admin_password" type="password" required minlength="12" maxlength="128" autocomplete="new-password"></div>
                        <div class="field"><label for="admin_password_confirmation">Confirm password</label><input id="admin_password_confirmation" name="admin_password_confirmation" type="password" required minlength="12" maxlength="128" autocomplete="new-password"></div>
                    </div>
                    <p class="small">The installer will create the database tables, add the foundation’s starter content, and create your administrator account. Use a new, strong password.</p>
                    <button type="submit" <?= $allReady ? '' : 'disabled' ?>>Install my website</button>
                </form>
            <?php } ?>
        </section>
    </main>
    </body>
    </html>
    <?php
}

$checks = [
    'PHP 8.3 or newer' => PHP_VERSION_ID >= 80300,
    'PDO MySQL extension' => extension_loaded('pdo_mysql'),
    'Required PHP extensions' => extension_loaded('ctype') && extension_loaded('dom') && extension_loaded('fileinfo') && extension_loaded('mbstring') && extension_loaded('openssl') && extension_loaded('session') && extension_loaded('tokenizer') && extension_loaded('xml'),
    'Composer dependencies included' => is_file($basePath.'/vendor/autoload.php'),
    'Application folders writable' => is_writable($basePath)
        && is_writable($basePath.'/storage/app')
        && is_writable($basePath.'/storage/framework/cache/data')
        && is_writable($basePath.'/storage/framework/sessions')
        && is_writable($basePath.'/storage/framework/views')
        && is_writable($basePath.'/storage/logs')
        && is_writable($basePath.'/bootstrap/cache'),
];

$installed = $lockStatus === 'installed';
$blocked = is_file($envPath) && ! $failedAttempt && ! $installed;
$errors = [];
$warning = null;
$complete = false;
$values = [
    'app_url' => 'https://yourdomain.com',
    'db_host' => 'localhost',
    'db_port' => '3306',
    'db_name' => '',
    'db_user' => '',
    'admin_name' => '',
    'admin_email' => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ! $installed && ! $blocked) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Strict',
    ]);
    session_start();

    if (! isset($_SESSION['installer_csrf'])) {
        $_SESSION['installer_csrf'] = bin2hex(random_bytes(32));
    }
    $csrf = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if (! hash_equals($_SESSION['installer_csrf'], $csrf)) {
        $errors[] = 'This setup form expired. Reload the page and try again.';
    }

    foreach (['app_url', 'db_host', 'db_port', 'db_name', 'db_user', 'admin_name', 'admin_email'] as $key) {
        $postedValue = $_POST[$key] ?? '';
        $values[$key] = is_string($postedValue) ? trim($postedValue) : '';
    }

    $dbPassword = is_string($_POST['db_password'] ?? null) ? $_POST['db_password'] : '';
    $adminPassword = is_string($_POST['admin_password'] ?? null) ? $_POST['admin_password'] : '';
    $adminPasswordConfirmation = is_string($_POST['admin_password_confirmation'] ?? null) ? $_POST['admin_password_confirmation'] : '';
    $urlParts = filter_var($values['app_url'], FILTER_VALIDATE_URL) ? parse_url($values['app_url']) : false;

    if (! $urlParts || ! in_array($urlParts['scheme'] ?? '', ['http', 'https'], true) || empty($urlParts['host'])) {
        $errors[] = 'Enter a valid website address beginning with https:// (recommended) or http://.';
    } elseif (strlen($values['app_url']) > 255) {
        $errors[] = 'The website address must be 255 characters or fewer.';
    }
    if (! preg_match('/^[A-Za-z0-9._:-]{1,253}$/', $values['db_host'])) {
        $errors[] = 'Enter the database host shown in cPanel.';
    }
    if (! ctype_digit($values['db_port']) || (int) $values['db_port'] < 1 || (int) $values['db_port'] > 65535) {
        $errors[] = 'Enter a valid database port.';
    }
    if (! preg_match('/^[A-Za-z0-9_-]{1,64}$/', $values['db_name']) || ! preg_match('/^[A-Za-z0-9_-]{1,64}$/', $values['db_user'])) {
        $errors[] = 'Enter the database name and username exactly as shown in cPanel.';
    }
    if (strlen($dbPassword) > 256 || preg_match('/[\x00-\x1F\x7F]/', $dbPassword)) {
        $errors[] = 'The database password must be 256 characters or fewer and cannot contain control characters.';
    }
    if ($values['admin_name'] === '' || preg_match('/[\x00-\x1F\x7F]/', $values['admin_name'])) {
        $errors[] = 'Enter your name using ordinary letters and spaces.';
    } elseif (strlen($values['admin_name']) > 150) {
        $errors[] = 'Your name must be 150 characters or fewer.';
    }
    if (! filter_var($values['admin_email'], FILTER_VALIDATE_EMAIL) || strlen($values['admin_email']) > 190) {
        $errors[] = 'Enter a valid administrator email address.';
    }
    if ($dbPassword === '') {
        $errors[] = 'Enter the database password from cPanel.';
    }
    if (strlen($adminPassword) < 12 || strlen($adminPassword) > 128) {
        $errors[] = 'Choose an administrator password between 12 and 128 characters.';
    }
    if (! hash_equals($adminPassword, $adminPasswordConfirmation)) {
        $errors[] = 'The administrator passwords do not match.';
    }
    if (in_array(false, $checks, true)) {
        $errors[] = 'The server is missing one or more requirements listed above.';
    }

    $lockHandle = null;
    $retryDatabaseFingerprint = null;
    $databaseFingerprint = hash('sha256', implode("\0", [$values['db_host'], $values['db_port'], $values['db_name'], $values['db_user']]));
    if (! $errors) {
        $lockHandle = fopen($lockPath, 'c+');
        if ($lockHandle === false || ! flock($lockHandle, LOCK_EX | LOCK_NB)) {
            $errors[] = 'Another installation is running. Wait a minute, then reload this page.';
            if (is_resource($lockHandle)) {
                fclose($lockHandle);
            }
            $lockHandle = null;
        } else {
            rewind($lockHandle);
            $currentLockStatus = trim((string) stream_get_contents($lockHandle));
            $recoverableAttempt = $currentLockStatus === 'failed'
                || preg_match('/^(?:failed|installing):[a-f0-9]{64}$/', $currentLockStatus) === 1;
            if ($currentLockStatus === 'installed') {
                $installed = true;
            } elseif (is_file($envPath) && ! $recoverableAttempt) {
                $blocked = true;
            } else {
                if (preg_match('/^(?:failed|installing):([a-f0-9]{64})$/', $currentLockStatus, $matches)) {
                    $retryDatabaseFingerprint = $matches[1];
                }
                try {
                    saveInstallLock($lockHandle, 'installing:'.$databaseFingerprint);
                } catch (Throwable $error) {
                    $errors[] = 'The installer could not create its safety lock. Check that storage/app is writable.';
                }
            }
        }
    }

    if ($installed || $blocked) {
        if (is_resource($lockHandle)) {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    } elseif (! $errors && is_resource($lockHandle)) {
        $environmentWritten = false;
        $stage = 'connecting to the MySQL database';
        $retryingSameDatabase = $retryDatabaseFingerprint !== null && hash_equals($retryDatabaseFingerprint, $databaseFingerprint);
        $failedDatabaseFingerprint = $retryDatabaseFingerprint ?? $databaseFingerprint;

        try {
            set_time_limit(300);
            $dsn = 'mysql:host='.$values['db_host'].';port='.(int) $values['db_port'].';dbname='.$values['db_name'].';charset=utf8mb4';
            $pdo = new PDO($dsn, $values['db_user'], $dbPassword, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 8,
            ]);
            if ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) && ! $retryingSameDatabase) {
                throw new RuntimeException('The selected database is not empty. Create a new empty database in cPanel to protect existing data.');
            }
            $pdo = null;

            $stage = 'saving the website settings';
            $environment = [
                'APP_ENV' => 'production',
                'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
                'APP_DEBUG' => 'false',
                'APP_URL' => installEnvQuote(rtrim($values['app_url'], '/')),
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => installEnvQuote($values['db_host']),
                'DB_PORT' => (string) (int) $values['db_port'],
                'DB_DATABASE' => installEnvQuote($values['db_name']),
                'DB_USERNAME' => installEnvQuote($values['db_user']),
                'DB_PASSWORD' => installEnvQuote($dbPassword),
                'SESSION_DRIVER' => 'file',
                'CACHE_STORE' => 'file',
                'QUEUE_CONNECTION' => 'sync',
                'FILESYSTEM_DISK' => 'public',
                'MAIL_MAILER' => 'log',
                'LOG_LEVEL' => 'error',
            ];
            writeProductionEnvironment($basePath.'/.env.example', $envPath, $environment);
            $environmentWritten = true;

            $stage = 'creating the website database and starter content';
            chdir($basePath);
            require_once $basePath.'/vendor/autoload.php';
            $app = require $basePath.'/bootstrap/app.php';
            $app->make(Kernel::class)->bootstrap();

            if (Artisan::call('migrate', ['--force' => true, '--seed' => true]) !== 0) {
                throw new RuntimeException('Database migrations or starter content could not be completed.');
            }

            $stage = 'creating the administrator account';
            DB::transaction(function () use ($values, $adminPassword): void {
                $role = Role::query()->where('name', 'super-administrator')->firstOrFail();
                $user = User::query()->updateOrCreate(
                    ['email' => strtolower($values['admin_email'])],
                    [
                        'name' => $values['admin_name'],
                        'password' => $adminPassword,
                        'email_verified_at' => now(),
                    ],
                );
                $user->roles()->syncWithoutDetaching([$role->getKey()]);
            });

            $stage = 'creating the public media folder';
            try {
                if (Artisan::call('storage:link') !== 0) {
                    $warning = 'Your host did not create the public uploads link automatically. Ask hosting support to enable Laravel storage links.';
                }
            } catch (Throwable $linkError) {
                appendInstallLog($basePath, $linkError);
                $warning = 'Your host did not create the public uploads link automatically. Ask hosting support to enable Laravel storage links.';
            }

            saveInstallLock($lockHandle, 'installed');
            $complete = true;
        } catch (Throwable $error) {
            appendInstallLog($basePath, $error);
            $failedFingerprint = $environmentWritten ? $databaseFingerprint : $failedDatabaseFingerprint;
            saveInstallLock($lockHandle, is_file($envPath) ? 'failed:'.$failedFingerprint : '');
            if (strpos($error->getMessage(), 'The selected database is not empty.') === 0) {
                $errors[] = 'The database you selected already contains tables. Create a new empty database in cPanel, then try again.';
            } else {
                $errors[] = 'Setup stopped while '.$stage.'. Check the database details and permissions, then try again. Technical details are in storage/logs/installer.log.';
            }
        }

        flock($lockHandle, LOCK_UN);
        fclose($lockHandle);
    }
}

if (session_status() !== PHP_SESSION_ACTIVE && ! $installed && ! $blocked) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Strict',
    ]);
    session_start();
}
if (! isset($_SESSION['installer_csrf'])) {
    $_SESSION['installer_csrf'] = bin2hex(random_bytes(32));
}

renderInstaller($checks, $errors, $values, (string) $_SESSION['installer_csrf'], $complete, $warning, $installed, $blocked);
