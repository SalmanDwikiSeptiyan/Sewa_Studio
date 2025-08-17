<?php
// classes/Studio.php

class Studio {
    public $id;
    public $nama;
    public $harga;
    public $fasilitas;
    public $gambar;

    public function __construct($id, $nama, $harga, $fasilitas, $gambar) {
        $this->id = $id;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->fasilitas = $fasilitas;
        $this->gambar = $gambar;
    }

    public function tampilkanCard() {
        echo "
        <div style='width:300px; border:1px solid #ccc; border-radius:10px; margin:10px; overflow:hidden; box-shadow:0px 2px 8px rgba(0,0,0,0.1);'>
            <img src='{$this->gambar}' alt='{$this->nama}' style='width:100%; height:200px; object-fit:cover;'>
            <div style='padding:15px;'>
                <h2 style='margin:0; font-size:20px;'>{$this->nama}</h2>
                <p><b>Harga:</b> Rp " . number_format($this->harga,0,",",".") . " / jam</p>
                <div style='display:flex; gap:10px;'>
                    <a href='booking.php?id={$this->id}' style='padding:10px 15px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>Booking</a>
                    <a href='detail.php?id={$this->id}' style='padding:10px 15px; background:#2196F3; color:white; text-decoration:none; border-radius:5px;'>Detail</a>
                </div>
            </div>
        </div>
        ";
    }
}
