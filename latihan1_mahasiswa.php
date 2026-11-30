<?php
// Latihan 1: class Mahasiswa
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo htmlspecialchars("$this->nim | $this->nama | $this->programStudi") . "<br>";
    }

    public function ubahProgramStudi($baru)
    {
        $this->programStudi = $baru;
    }
}

$m1 = new Mahasiswa("2024001", "Andi", "Informatika");
$m2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra", "Teknik Elektro");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Latihan 1</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="lab">
<h2>Latihan 1: Class Mahasiswa</h2>

<div class="card"><h3>Data awal</h3>
<?php $m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData(); ?></div>

<?php $m1->ubahProgramStudi("Data Science"); ?>
<div class="card"><h3>Setelah program studi Andi diubah</h3>
<p>Hanya object pertama yang berubah, bukti tiap object berdiri sendiri.</p>
<?php $m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData(); ?></div>
</main></body></html>
