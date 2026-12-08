<?php
session_start();

// Database configuration (override in includes/config.local.php for live/custom environments)
if (file_exists(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'wood_connect');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

// Automatic Base URL & Base Path calculation (works in any subfolder or domain root)
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
$protocol = $is_https ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$project_root = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: (__DIR__ . '/..'));
$doc_root_raw = $_SERVER['DOCUMENT_ROOT'] ?? '';
$doc_root = $doc_root_raw ? str_replace('\\', '/', realpath($doc_root_raw) ?: $doc_root_raw) : '';
$doc_root = rtrim($doc_root, '/');

$base_path = '';
if ($doc_root !== '' && strncasecmp($project_root, $doc_root, strlen($doc_root)) === 0) {
    $relative = substr($project_root, strlen($doc_root));
    if ($relative === '' || $relative[0] === '/') {
        $base_path = rtrim($relative, '/');
    }
}

$base_url = $protocol . '://' . $host . $base_path;

// Application settings
define('SITE_NAME', 'WOOD CONNECT');
define('SITE_URL', $base_url);
define('BASE_URL', $base_url);
define('BASE_PATH', $base_path);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Nigerian states and LGAs
$nigerian_states = [
    'Ondo' => ['Akure South', 'Akure North', 'Ondo West', 'Ondo East', 'Owo', 'Okitipupa'],
    'Ekiti' => ['Ado Ekiti', 'Ikere', 'Ise/Orun', 'Emure', 'Ijero'],
    'Osun' => ['Osogbo', 'Ilesa', 'Ife Central', 'Ife East', 'Iwo'],
    'Oyo' => ['Ibadan North', 'Ibadan South', 'Ibadan South West', 'Ogbomoso North', 'Oyo East'],
    'Ogun' => ['Abeokuta South', 'Abeokuta North', 'Sagamu', 'Ijebu Ode', 'Ilaro'],
    'Lagos' => ['Lagos Island', 'Lagos Mainland', 'Ikeja', 'Surulere', 'Alimosho']
];

// Timber species aliases for normalization
$species_aliases = [
    'Milicia excelsa' => ['Iroko', 'Odum', 'Mvule'],
    'Khaya ivorensis' => ['Mahogany', 'Oganwo', 'African Mahogany'],
    'Tectona grandis' => ['Teak', 'Teakwood'],
    'Gmelina arborea' => ['Gmelina', 'Beechwood'],
    'Nauclea diderrichii' => ['Opepe', 'Bilinga'],
    'Terminalia superba' => ['Afara', 'White Afara', 'Limba']
];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("
        <!DOCTYPE html>
        <html>
        <head>
            <title>Database Connection Error - WOOD CONNECT</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body class='bg-light'>
            <div class='container py-5'>
                <div class='row justify-content-center'>
                    <div class='col-md-6'>
                        <div class='card shadow'>
                            <div class='card-header bg-danger text-white'>
                                <h4 class='mb-0'><i class='fas fa-database me-2'></i>Database Connection Error</h4>
                            </div>
                            <div class='card-body text-center p-5'>
                                <i class='fas fa-database fa-4x text-muted mb-4'></i>
                                <h3>Database Connection Failed</h3>
                                <p class='text-muted mb-4'>
                                    Unable to connect to the database. Please check your database configuration.
                                </p>
                                <div class='alert alert-info'>
                                    <strong>Error Details:</strong><br>
                                    " . $e->getMessage() . "
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
    ");
}

// Include other required files
require_once 'functions.php';
require_once 'auth.php';
