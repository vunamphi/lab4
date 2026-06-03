<?php

class Laptop {
    public $maMay;
    public $mauSac;
    public $kichThuoc;
    public $ram;
    public $oCung;

    // Hàm khởi tạo
    public function __construct($maMay, $mauSac, $kichThuoc, $ram, $oCung)
    {
        $this->maMay = $maMay;
        $this->mauSac = $mauSac;
        $this->kichThuoc = $kichThuoc;
        $this->ram = $ram;
        $this->oCung = $oCung;
    }

    // Method xuất thông tin
    public function xuatThongTin()
    {
        echo $this->maMay . "<br>";
        echo $this->mauSac . "<br>";
        echo $this->kichThuoc . "<br>";
        echo $this->ram . "GB<br>";
        echo $this->oCung . "GB<br>";
    }
}

// Tạo object
$laptop_hieu = new Laptop("msio1", "trắng", "15inch", 16, 256);

// Gọi method
$laptop_hieu->xuatThongTin();

?>