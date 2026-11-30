<?php
// Front controller: semua request lewat sini.
ob_start();                       // supaya redirect tetap bisa dipakai setelah template dimuat
session_start();

define("BASE_URL", "/lab10_php_oop");   // samakan dengan RewriteBase di .htaccess

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Upload.php";

// ---- fungsi bantu ----
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function redirect($route) {
    header("Location: " . BASE_URL . "/" . ltrim($route, "/"));
    exit;
}

function flash($msg, $type = "ok") {
    $_SESSION["flash"] = ["msg" => $msg, "type" => $type];
}

function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

// ---- routing ----
$path     = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

// Whitelist: hanya route di sini yang boleh dibuka
$routes = [
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php"
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

try {
    if (isset($routes[$routeKey])) {
        require $routes[$routeKey];
    } else {
        http_response_code(404);
        echo '<div class="card"><h2>404: halaman tidak ditemukan</h2>'
           . '<p>Alamat yang kamu buka tidak terdaftar di aplikasi ini.</p>'
           . '<a class="btn" href="' . BASE_URL . '/barang/index">Ke data barang</a></div>';
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo '<div class="alert err">' . e($ex->getMessage()) . '</div>';
}

include __DIR__ . "/template/footer.php";
