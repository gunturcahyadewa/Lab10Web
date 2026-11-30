<?php
/**
 * Class Database: mengelola koneksi MySQLi dan operasi data.
 * Semua operasi yang menerima input memakai prepared statement.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan pastikan MySQL menyala.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Hanya untuk SQL tetap TANPA input pengguna.
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- users ----------
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- data_barang ----------
    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();   // null jika tidak ada
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssddis", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        return $stmt->execute();
    }

    // $gambar = null berarti gambar lama tidak diubah
    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar = null)
    {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssddisi", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssddii", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
