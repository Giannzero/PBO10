<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gaji = 6000000;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function hitungGaji() { return $this->gaji; }
}
class PegawaiTetap extends Pegawai {
    public function hitungGaji() { return $this->gaji; }
}
class PegawaiKontrak extends Pegawai {
    public function hitungGaji() { return $this->gaji * 0.6666667; }
}
final class LaporanPegawai {
    public function tampilkan(Pegawai $peg) {
        echo "NIP : " . $peg->getNip() . "<br>";
        echo "Nama : " . $peg->getNama() . "<br>";
        echo "Gaji : Rp " . number_format(
            $peg->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];
$laporan = new LaporanPegawai();
foreach ($data as $peg) {
    $laporan->tampilkan($peg);
}