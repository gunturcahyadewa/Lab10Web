<?php
/**
 * Class Upload: menyimpan dan menghapus file gambar dengan aman.
 * Hanya jpg, jpeg, png, gif, webp, maksimal 2 MB, nama file diacak.
 */
class Upload
{
    const ALLOWED = ["jpg", "jpeg", "png", "gif", "webp"];
    const MAX_SIZE = 2097152; // 2 MB

    // Mengembalikan ['path' => 'gambar/xxx.jpg' | null, 'error' => pesan | null]
    public static function simpan($file)
    {
        // Tidak ada file dipilih: bukan error
        if (!$file || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ["path" => null, "error" => null];
        }
        if ($file["error"] !== UPLOAD_ERR_OK) {
            return ["path" => null, "error" => "Upload gambar gagal. Coba lagi."];
        }
        if ($file["size"] > self::MAX_SIZE) {
            return ["path" => null, "error" => "Ukuran gambar maksimal 2 MB."];
        }

        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED, true) || @getimagesize($file["tmp_name"]) === false) {
            return ["path" => null, "error" => "File harus berupa gambar (jpg, png, gif, webp)."];
        }

        $dir = __DIR__ . "/../gambar/";
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $nama = bin2hex(random_bytes(8)) . "." . $ext;
        if (!move_uploaded_file($file["tmp_name"], $dir . $nama)) {
            return ["path" => null, "error" => "Gambar tidak bisa disimpan di folder gambar."];
        }
        return ["path" => "gambar/" . $nama, "error" => null];
    }

    // Hapus file lama (hanya yang berada di folder gambar/)
    public static function hapus($path)
    {
        if (!$path || strpos($path, "gambar/") !== 0) return;
        $file = __DIR__ . "/../gambar/" . basename($path);
        if (is_file($file)) @unlink($file);
    }
}
