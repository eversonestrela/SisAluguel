<?php
declare(strict_types=1);

// ── Load .env file ─────────────────────────────────────────
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);
        if ($key !== '') {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// ── Constants ──────────────────────────────────────────────
define('APP_PATH',    dirname(__DIR__) . '/app');
define('CONFIG_PATH', dirname(__DIR__) . '/config');
define('PUBLIC_PATH', __DIR__);
define('APP_VERSION', '1.0.0');

// ── Error Reporting ────────────────────────────────────────
$config = require CONFIG_PATH . '/app.php';
if ($config['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

date_default_timezone_set($config['timezone'] ?? 'America/Sao_Paulo');

// ── Autoloader ─────────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    // Map namespace segments to folder names (lowercase)
    $map = [
        'Core\\'          => APP_PATH . '/Core/',
        'Controllers\\'   => APP_PATH . '/controllers/',
        'Services\\'      => APP_PATH . '/services/',
        'Repositories\\'  => APP_PATH . '/repositories/',
    ];

    foreach ($map as $prefix => $base) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $base . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});

// ── Helpers & Session ──────────────────────────────────────
require_once APP_PATH . '/Core/Helpers.php';
Core\Session::start();

// ── Router ─────────────────────────────────────────────────
use Core\Router;

// Auth
Router::get('/login',  'Controllers\AuthController@showLogin');
Router::post('/login', 'Controllers\AuthController@login');
Router::post('/logout','Controllers\AuthController@logout');

// Dashboard
Router::get('/',         'Controllers\DashboardController@index', 'auth');
Router::get('/dashboard','Controllers\DashboardController@index', 'auth');

// Properties
Router::get('/properties',         'Controllers\PropertyController@index',  'auth');
Router::get('/properties/create',  'Controllers\PropertyController@create', 'owner_admin');
Router::post('/properties',        'Controllers\PropertyController@store',  'owner_admin');
Router::get('/properties/{id}',    'Controllers\PropertyController@show',   'auth');
Router::get('/properties/{id}/edit','Controllers\PropertyController@edit',  'owner_admin');
Router::post('/properties/{id}/update','Controllers\PropertyController@update','owner_admin');
Router::post('/properties/{id}/delete','Controllers\PropertyController@delete','owner_admin');

// Contracts
Router::get('/contracts',              'Controllers\ContractController@index',     'auth');
Router::get('/contracts/create',       'Controllers\ContractController@create',    'admin');
Router::post('/contracts',             'Controllers\ContractController@store',     'admin');
Router::get('/contracts/{id}',         'Controllers\ContractController@show',      'auth');
Router::post('/contracts/{id}/cancel', 'Controllers\ContractController@cancel',    'admin');
Router::post('/contracts/{id}/upload', 'Controllers\ContractController@uploadDoc', 'admin');

// Boletos
Router::get('/boletos',               'Controllers\BoletoController@index',    'auth');
Router::get('/boletos/create',        'Controllers\BoletoController@create',   'admin');
Router::post('/boletos',              'Controllers\BoletoController@store',    'admin');
Router::get('/boletos/{id}',          'Controllers\BoletoController@show',     'auth');
Router::post('/boletos/{id}/pay',     'Controllers\BoletoController@markPaid', 'auth');

// Maintenances
Router::get('/maintenances',                  'Controllers\MaintenanceController@index',       'auth');
Router::get('/maintenances/create',           'Controllers\MaintenanceController@create',      'tenant');
Router::post('/maintenances',                 'Controllers\MaintenanceController@store',       'tenant');
Router::get('/maintenances/{id}',             'Controllers\MaintenanceController@show',        'auth');
Router::post('/maintenances/{id}/status',     'Controllers\MaintenanceController@updateStatus','admin');

// Messages
Router::get('/messages',              'Controllers\MessageController@inbox',   'auth');
Router::get('/messages/sent',         'Controllers\MessageController@sent',    'auth');
Router::get('/messages/compose',      'Controllers\MessageController@compose', 'auth');
Router::get('/messages/compose/{to}', 'Controllers\MessageController@compose', 'auth');
Router::post('/messages/send',        'Controllers\MessageController@send',    'auth');
Router::get('/messages/{id}',         'Controllers\MessageController@show',    'auth');

// Notices
Router::get('/notices',               'Controllers\NoticeController@index',  'auth');
Router::get('/notices/create',        'Controllers\NoticeController@create', 'admin');
Router::post('/notices',              'Controllers\NoticeController@store',  'admin');
Router::get('/notices/{id}/edit',     'Controllers\NoticeController@edit',   'admin');
Router::post('/notices/{id}/update',  'Controllers\NoticeController@update', 'admin');
Router::post('/notices/{id}/delete',  'Controllers\NoticeController@delete', 'admin');

// Users
Router::get('/users',               'Controllers\UserController@index',         'admin');
Router::get('/users/create',        'Controllers\UserController@create',        'admin');
Router::post('/users',              'Controllers\UserController@store',         'admin');
Router::get('/users/{id}/edit',     'Controllers\UserController@edit',          'admin');
Router::post('/users/{id}/update',  'Controllers\UserController@update',        'admin');
Router::post('/users/{id}/delete',  'Controllers\UserController@destroy',       'admin');
Router::get('/profile',             'Controllers\UserController@profile',       'auth');
Router::post('/profile/update',     'Controllers\UserController@updateProfile', 'auth');

// Reports
Router::get('/reports', 'Controllers\ReportController@index', 'admin');

// Settings
Router::get('/settings',         'Controllers\ApiController@settings',   'admin');
Router::post('/settings/save',   'Controllers\ApiController@saveConfig', 'admin');

// API (JSON)
Router::get('/api/notifications',               'Controllers\ApiController@notifications',        'auth');
Router::post('/api/notifications/{id}/read',    'Controllers\ApiController@markNotificationRead', 'auth');
Router::get('/api/unread-count',                'Controllers\ApiController@unreadCount',          'auth');

// ── Dispatch ───────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
Router::dispatch($uri, $method);
