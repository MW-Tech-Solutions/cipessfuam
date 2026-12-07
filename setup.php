<?php

declare(strict_types=1);

/**
 * IPESS - JOSTUM Web Deployment & Maintenance Runner
 *
 * Allows authorized administrators on shared hosting / cPanel servers
 * to run Laravel migrations, institutional seeders, storage symlinks,
 * cache management, and MySQLi health checks via browser.
 *
 * Security: Requires DEPLOY_SETUP_TOKEN from .env + CSRF token.
 */

session_start();

$basePath = __DIR__;
if (! file_exists($basePath . '/vendor/autoload.php')) {
    http_response_code(500);
    exit('Composer dependencies not installed. Run "composer install" first.');
}

require $basePath . '/vendor/autoload.php';
$app = require $basePath . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\MysqliConnectionService;
use Illuminate\Support\Facades\Artisan;

/**
 * Read a key directly from .env so setup.php still works even when
 * Laravel's config cache (bootstrap/cache/config.php) is active.
 */
function readEnvDirect(string $envFile, string $key): string
{
    if (! is_file($envFile) || ! is_readable($envFile)) {
        return '';
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_starts_with($line, $key . '=')) {
            $val = trim(substr($line, strlen($key) + 1));
            return trim($val, "\"'");
        }
    }

    return '';
}

$configuredToken = readEnvDirect($basePath . '/.env', 'DEPLOY_SETUP_TOKEN');
if ($configuredToken === '') {
    $configuredToken = (string) env('DEPLOY_SETUP_TOKEN', '');
}
$isAuthenticated = false;
$authError = null;
$commandOutput = null;
$commandStatus = null;
$lastActionLabel = null;
$mysqliDiagnostics = null;

if (empty($_SESSION['setup_csrf'])) {
    $_SESSION['setup_csrf'] = bin2hex(random_bytes(24));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_logout'])) {
    unset($_SESSION['setup_authed']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['access_token'])) {
    $submitted = trim((string) $_POST['access_token']);
    if ($configuredToken === '') {
        $authError = 'DEPLOY_SETUP_TOKEN is not set in your .env file. Set it first to unlock this runner.';
    } elseif (hash_equals($configuredToken, $submitted)) {
        $_SESSION['setup_authed'] = true;
    } else {
        $authError = 'Invalid deployment setup token.';
    }
}

$isAuthenticated = ! empty($_SESSION['setup_authed']) && $configuredToken !== '';

if ($isAuthenticated && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (! hash_equals($_SESSION['setup_csrf'], $csrf)) {
        $commandStatus = 'error';
        $commandOutput = 'Invalid CSRF token. Please refresh the page and retry.';
    } else {
        $action = (string) $_POST['action'];
        try {
            switch ($action) {
                case 'migrate':
                    $lastActionLabel = 'Run Pending Migrations (migrate --force)';
                    Artisan::call('migrate', ['--force' => true]);
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'migrate_fresh_seed':
                    $lastActionLabel = 'Fresh Migrate & Seed Institutional Data (migrate:fresh --seed --force)';
                    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'seed':
                    $lastActionLabel = 'Run Institutional Seeders (db:seed --force)';
                    Artisan::call('db:seed', ['--force' => true]);
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'storage_link':
                    $lastActionLabel = 'Create Public Storage Symlink (storage:link)';
                    Artisan::call('storage:link');
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'key_generate':
                    $lastActionLabel = 'Generate Application Key & Clear Config Cache';
                    Artisan::call('key:generate', ['--force' => true]);
                    $out = trim(Artisan::output());
                    Artisan::call('config:clear');
                    $commandOutput = trim($out . "\n" . trim(Artisan::output()));
                    $commandStatus = 'success';
                    break;

                case 'optimize_clear':
                    $lastActionLabel = 'Clear All Laravel Caches (optimize:clear)';
                    Artisan::call('optimize:clear');
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'optimize_prod':
                    $lastActionLabel = 'Optimize for Production (config/route/view cache)';
                    $out = [];
                    Artisan::call('config:cache');
                    $out[] = trim(Artisan::output());
                    Artisan::call('route:cache');
                    $out[] = trim(Artisan::output());
                    Artisan::call('view:cache');
                    $out[] = trim(Artisan::output());
                    $commandOutput = implode("\n", array_filter($out));
                    $commandStatus = 'success';
                    break;

                case 'migrate_status':
                    $lastActionLabel = 'Check Migration Status (migrate:status)';
                    Artisan::call('migrate:status');
                    $commandOutput = trim(Artisan::output());
                    $commandStatus = 'success';
                    break;

                case 'mysqli_health':
                    $lastActionLabel = 'Native MySQLi Health Diagnostics';
                    $svc = new MysqliConnectionService();
                    $mysqliDiagnostics = $svc->getHealthDiagnostics();
                    $commandOutput = $mysqliDiagnostics['connected']
                        ? "Connected to {$mysqliDiagnostics['database']} ({$mysqliDiagnostics['server_version']}) in {$mysqliDiagnostics['latency_ms']} ms. Tables: {$mysqliDiagnostics['table_count']}, Charset: {$mysqliDiagnostics['schema_charset']}."
                        : 'MySQLi Error: ' . ($mysqliDiagnostics['error'] ?? 'Unknown failure');
                    $commandStatus = $mysqliDiagnostics['connected'] ? 'success' : 'error';
                    break;

                case 'export_sql':
                    $lastActionLabel = 'Regenerate database/sql/ipess_jostum_db.sql';
                    $svc = new MysqliConnectionService();
                    $dir = $basePath . '/database/sql';
                    if (! is_dir($dir)) {
                        mkdir($dir, 0775, true);
                    }
                    $sql = "CREATE DATABASE IF NOT EXISTS `ipess_jostum_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\nUSE `ipess_jostum_db`;\n\n" . $svc->generateSqlBackup();
                    $file = $dir . '/ipess_jostum_db.sql';
                    file_put_contents($file, $sql);
                    $commandOutput = 'Saved standalone SQL dump to database/sql/ipess_jostum_db.sql (' . number_format(strlen($sql)) . ' bytes).';
                    $commandStatus = 'success';
                    break;

                default:
                    $commandStatus = 'error';
                    $commandOutput = 'Unknown command requested.';
            }
        } catch (Throwable $e) {
            $commandStatus = 'error';
            $commandOutput = $e->getMessage();
        }
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPESS - JOSTUM | Server Setup &amp; Migration Runner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ipess-forest: #0B4F32;
            --ipess-emerald: #157347;
            --ipess-gold: #D97706;
            --ipess-bg: #F8FAFC;
        }
        body { background: var(--ipess-bg); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #0F172A; }
        .topbar { background: #062D1C; color: #FFFFFF; }
        .btn-ipess { background: var(--ipess-forest); border-color: var(--ipess-forest); color: #FFFFFF; font-weight: 600; }
        .btn-ipess:hover { background: var(--ipess-emerald); border-color: var(--ipess-emerald); color: #FFFFFF; }
        .terminal-box { background: #0F172A; color: #E2E8F0; font-family: Consolas, Monaco, monospace; font-size: 0.84rem; border-radius: 0.65rem; max-height: 360px; overflow: auto; white-space: pre-wrap; }
    </style>
</head>
<body>
    <header class="topbar py-3 mb-4 shadow-sm">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold"><i class="bi bi-terminal-fill text-warning me-2"></i>IPESS – JOSTUM Server Setup &amp; Migration Runner</h5>
                <div class="small text-light opacity-75">PHP <?= h(PHP_VERSION) ?> | Laravel <?= h($app->version()) ?> | Env: <?= h((string) env('APP_ENV', 'local')) ?></div>
            </div>
            <div class="d-flex gap-2">
                <a href="/" class="btn btn-outline-light btn-sm"><i class="bi bi-globe2 me-1"></i>Open Website</a>
                <?php if ($isAuthenticated): ?>
                    <form method="POST" class="d-inline">
                        <button type="submit" name="setup_logout" value="1" class="btn btn-warning btn-sm text-dark fw-semibold">
                            <i class="bi bi-lock-fill me-1"></i>Lock Runner
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container pb-5">
        <?php if (! $isAuthenticated): ?>
            <div class="row justify-content-center mt-5">
                <div class="col-md-5">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <span class="badge bg-success-subtle text-success border px-3 py-2 mb-2">
                                    <i class="bi bi-shield-lock-fill me-1"></i>Protected Deployment Utility
                                </span>
                                <h4 class="fw-bold mb-1">Unlock Setup Runner</h4>
                                <p class="small text-muted mb-0">Enter the <code>DEPLOY_SETUP_TOKEN</code> configured in your server's <code>.env</code> file.</p>
                            </div>

                            <?php if ($authError): ?>
                                <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= h($authError) ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Deployment Setup Token</label>
                                    <input type="password" name="access_token" class="form-control" required autofocus placeholder="Enter DEPLOY_SETUP_TOKEN">
                                </div>
                                <button type="submit" class="btn btn-ipess w-100 py-2">
                                    <i class="bi bi-unlock-fill me-1"></i>Authenticate &amp; Open Runner
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning border-0 shadow-sm small d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-shield-exclamation fs-5 text-warning-emphasis"></i>
                <div>
                    <strong>Security Notice:</strong> Remove or clear <code>DEPLOY_SETUP_TOKEN</code> in <code>.env</code> (or delete <code>setup.php</code>) after finishing initial server deployment.
                </div>
            </div>

            <?php if ($commandOutput !== null): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold small">
                            <i class="bi <?= $commandStatus === 'success' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' ?> me-1"></i>
                            <?= h($lastActionLabel ?? 'Command Output') ?>
                        </span>
                        <span class="badge <?= $commandStatus === 'success' ? 'bg-success' : 'bg-danger' ?> text-uppercase"><?= h((string) $commandStatus) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="terminal-box p-3"><?= h($commandOutput !== '' ? $commandOutput : 'Command completed with no console output.') ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Database Migrations & Seeders -->
                <div class="col-lg-6">
                    <div class="card border shadow-sm h-100 rounded-3">
                        <div class="card-header bg-white fw-bold text-success">
                            <i class="bi bi-database-gear me-2"></i>Database Migrations &amp; Institutional Seeders
                        </div>
                        <div class="card-body d-grid gap-3">
                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="migrate">
                                <div>
                                    <div class="fw-semibold small">Run Pending Migrations</div>
                                    <div class="small text-muted">Executes <code>php artisan migrate --force</code> safely without data loss.</div>
                                </div>
                                <button type="submit" class="btn btn-ipess btn-sm flex-shrink-0"><i class="bi bi-play-fill me-1"></i>Run Migrate</button>
                            </form>

                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="seed">
                                <div>
                                    <div class="fw-semibold small">Run Institutional Seeders</div>
                                    <div class="small text-muted">Executes <code>php artisan db:seed --force</code> (idempotent updates).</div>
                                </div>
                                <button type="submit" class="btn btn-outline-success btn-sm flex-shrink-0"><i class="bi bi-database-add me-1"></i>Run Seeders</button>
                            </form>

                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="migrate_status">
                                <div>
                                    <div class="fw-semibold small">Check Migration Status</div>
                                    <div class="small text-muted">Lists all ran and pending migrations.</div>
                                </div>
                                <button type="submit" class="btn btn-outline-secondary btn-sm flex-shrink-0"><i class="bi bi-list-check me-1"></i>Status</button>
                            </form>

                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-danger-subtle rounded border border-danger-subtle" onsubmit="return confirm('WARNING: This drops ALL tables and re-seeds the database from scratch. Continue?');">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="migrate_fresh_seed">
                                <div>
                                    <div class="fw-semibold small text-danger">Fresh Migrate &amp; Seed (Destructive)</div>
                                    <div class="small text-muted">Executes <code>migrate:fresh --seed --force</code> for initial installation only.</div>
                                </div>
                                <button type="submit" class="btn btn-danger btn-sm flex-shrink-0"><i class="bi bi-arrow-clockwise me-1"></i>Fresh + Seed</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Storage, Optimization & MySQLi Tools -->
                <div class="col-lg-6">
                    <div class="card border shadow-sm h-100 rounded-3">
                        <div class="card-header bg-white fw-bold text-success">
                            <i class="bi bi-sliders me-2"></i>Storage, Cache &amp; MySQLi Diagnostics
                        </div>
                        <div class="card-body d-grid gap-3">
                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="storage_link">
                                <div>
                                    <div class="fw-semibold small">Create Public Storage Symlink</div>
                                    <div class="small text-muted">Links <code>public/storage</code> to <code>storage/app/public</code> for portraits &amp; PDFs.</div>
                                </div>
                                <button type="submit" class="btn btn-ipess btn-sm flex-shrink-0"><i class="bi bi-link-45deg me-1"></i>Storage Link</button>
                            </form>

                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="optimize_clear">
                                <div>
                                    <div class="fw-semibold small">Clear All Caches</div>
                                    <div class="small text-muted">Runs <code>php artisan optimize:clear</code> (config, route, view, app cache).</div>
                                </div>
                                <button type="submit" class="btn btn-outline-primary btn-sm flex-shrink-0"><i class="bi bi-eraser-fill me-1"></i>Clear Cache</button>
                            </form>

                            <form method="POST" class="d-flex justify-content-between align-items-center gap-3 p-3 bg-light rounded border">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                <input type="hidden" name="action" value="optimize_prod">
                                <div>
                                    <div class="fw-semibold small">Optimize for Production</div>
                                    <div class="small text-muted">Caches configuration, routes, and compiled Blade views.</div>
                                </div>
                                <button type="submit" class="btn btn-outline-success btn-sm flex-shrink-0"><i class="bi bi-lightning-charge-fill me-1"></i>Optimize</button>
                            </form>

                            <div class="d-flex flex-wrap gap-2">
                                <form method="POST" class="flex-fill">
                                    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                    <input type="hidden" name="action" value="mysqli_health">
                                    <button type="submit" class="btn btn-outline-dark btn-sm w-100"><i class="bi bi-heart-pulse-fill me-1"></i>MySQLi Health Check</button>
                                </form>
                                <form method="POST" class="flex-fill">
                                    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                    <input type="hidden" name="action" value="export_sql">
                                    <button type="submit" class="btn btn-outline-dark btn-sm w-100"><i class="bi bi-filetype-sql me-1"></i>Regenerate SQL Dump</button>
                                </form>
                                <form method="POST" class="flex-fill" onsubmit="return confirm('Regenerating APP_KEY will invalidate existing sessions. Continue?');">
                                    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['setup_csrf']) ?>">
                                    <input type="hidden" name="action" value="key_generate">
                                    <button type="submit" class="btn btn-outline-warning text-dark btn-sm w-100"><i class="bi bi-key-fill me-1"></i>Generate APP_KEY</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
