<?php
/**
 * PlatesFull API v1 — Bootstrap
 *
 * Shared DB connection, session, CORS, and JSON helpers.
 * Every endpoint includes this file first.
 */

// ── Error reporting (non-verbose in production) ────────────────────────
ini_set('display_errors', false);
ini_set('error_reporting', E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
date_default_timezone_set('America/Monterrey');

// ── Session ────────────────────────────────────────────────────────────
ini_set("session.gc_maxlifetime", 1800);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── CORS headers (allow front-end dev server) ──────────────────────────
$allowedOrigins = [
    'http://localhost:5173',
    'http://localhost:3000',
    'https://uat3.platesfull.com',
    'https://platesfull.com',
    'https://www.platesfull.com',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
}
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── JSON response headers ──────────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');

// ── Database ───────────────────────────────────────────────────────────
$mysqli = new mysqli(
    'localhost',
    'uat3platesfull',
    '(-aRs5%T)WN!8x9#',
    'uat3platesfull_dbn_uat3_website'
);

if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Database connection failed',
    ]);
    exit;
}

$mysqli->set_charset('utf8mb4');

// ── Domain config ──────────────────────────────────────────────────────
$domainName            = "https://uat3.platesfull.com";
$urlChefDocumentsLink  = $domainName . "/chef-documents";
$urlCMSImagesLink      = $domainName . "/cms-images";
$bannerImagesFolder    = $domainName . "/banner-images";
$urlDishImagesLink     = $domainName . "/dish-images";
$urlNoImagesLink       = $domainName . "/no-images";

// ── CSRF helper ────────────────────────────────────────────────────────
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ── Utility functions ──────────────────────────────────────────────────
function jsonSuccess($data = []) {
    echo json_encode(array_merge(['success' => true], $data));
    exit;
}

function jsonError($message, $code = 400) {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'error'   => $message,
    ]);
    exit;
}

function clean($string) {
    $string = str_replace(' ', '-', $string);
    $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string);
    return preg_replace('/-+/', '-', $string);
}

function limitWords($string, $limit) {
    $words = preg_split('/\s+/', trim($string));
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '…';
    }
    return $string;
}
