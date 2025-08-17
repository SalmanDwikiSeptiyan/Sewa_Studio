<?php
require_once "classes/Studio.php";

$studios = [
    new Studio(1, "Studio1", 50000, "Drum standar, Gitar listrik, Bass, Mic standar", "assets/Studio1.jpg"),
    new Studio(2, "Studio2", 100000, "Drum Pearl, Gitar Fender, Mic Shure", "assets/Studio2.jpg"),
    new Studio(3, "Studio3", 200000, "Drum DW, Gitar Gibson Les Paul, Keyboard Korg, Mic Neumann, Akustik kedap", "assets/Studio3.jpg"),
];


$id = $_GET['id'] ?? null;
$studio = null;

foreach ($studios as $s) {
    if ($s->id == $id) {
        $studio = $s;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Studio</title>
</head>
<body style="font-family:Arial,sans-serif; background:#f5f5f5;">
    <h1 style="text-align:center; padding:20px; background:#333; color:white;">Detail Studio</h1>
    <?php if ($studio): ?>
        <div style="width:600px; margin:30px auto; border:1px solid #ccc; border-radius:10px; background:white; overflow:hidden; box-shadow:0px 2px 8px rgba(0,0,0,0.1);">
            <img src="<?= $studio->gambar ?>" style="width:100%; height:300px; object-fit:cover;">
            <div style="padding:20px;">
                <h2><?= $studio->nama ?></h2>
                <p><b>Harga:</b> Rp <?= number_format($studio->harga,0,",",".") ?> / jam</p>
                <p><b>Fasilitas Lengkap:</b> <?= $studio->fasilitas ?></p>
                <a href="index.php" style="display:inline-block; margin-top:10px; padding:10px 15px; background:#555; color:white; text-decoration:none; border-radius:5px;">Kembali</a>
            </div>
        </div>
    <?php else: ?>
        <p style="text-align:center; color:red;">Studio tidak ditemukan!</p>
    <?php endif; ?>
</body>
</html>
