<?php
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

session_start();
header('Content-Type: application/json; charset=utf-8');

function kirim($status, $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET' && $method !== 'POST') {
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    if ($method === 'GET') {
        $db = new Database();
        kirim(200, ['success' => true, 'data' => $db->getAllBarang()]);
    }

    if (!Auth::check()) {
        kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }

    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        kirim(400, ['success' => false, 'message' => 'Request harus JSON']);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $ambil = fn($k) => is_scalar($input[$k] ?? null) ? trim((string)$input[$k]) : '';

    $nama      = $ambil('nama');
    $kategori  = $ambil('kategori');
    $hargaJual = $ambil('harga_jual');
    $hargaBeli = $ambil('harga_beli');
    $stok      = $ambil('stok');

    if ($nama === '' || mb_strlen($nama) > 30
        || !in_array($kategori, ['Komputer', 'Elektronik', 'Hand Phone'], true)
        || !is_numeric($hargaJual) || $hargaJual < 0
        || !is_numeric($hargaBeli) || $hargaBeli < 0
        || filter_var($stok, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        kirim(400, ['success' => false, 'message' => 'Data tidak lengkap atau tidak valid']);
    }

    $db = new Database();
    if (!$db->insertBarang($nama, $kategori, $hargaJual, $hargaBeli, (int)$stok, null)) {
        kirim(500, ['success' => false, 'message' => 'Gagal menyimpan barang']);
    }

    kirim(201, ['success' => true, 'message' => 'Barang berhasil ditambahkan']);

} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}