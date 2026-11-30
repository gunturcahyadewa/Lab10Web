<?php
// 2.2 Praktik class Mobil
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: "  . htmlspecialchars($this->merk)  . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Class Mobil</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="lab">
<h2>Class dan Object: Mobil</h2>

<div class="card"><h3>Mobil pertama</h3><?php $mobilA->tampilkanInfo(); ?></div>

<?php $mobilA->gantiWarna("Merah"); ?>
<div class="card"><h3>Mobil pertama setelah ganti warna</h3><?php $mobilA->tampilkanInfo(); ?></div>

<div class="card"><h3>Mobil kedua (tidak ikut berubah)</h3><?php $mobilB->tampilkanInfo(); ?></div>
</main></body></html>
