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

// Step 1: form booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step1'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    // simpan data sementara
    $dataBooking = [
        'nama' => $nama,
        'tanggal' => $tanggal,
        'jam' => $jam,
        'studio' => $studio
    ];
}

// Step 2: form pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step2'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $metode = $_POST['metode'];

    $studioId = $_POST['studioId'];
    foreach ($studios as $s) {
        if ($s->id == $studioId) {
            $studio = $s;
            break;
        }
    }

    $dataPembayaran = [
        'nama' => $nama,
        'tanggal' => $tanggal,
        'jam' => $jam,
        'studio' => $studio,
        'metode' => $metode
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Studio</title>
</head>
<body style="font-family:Arial,sans-serif; background:#f5f5f5;">
    <h1 style="text-align:center; padding:20px; background:#333; color:white;">Booking Studio</h1>

    <?php if (isset($dataPembayaran)): ?>
        <!-- Step 3: Konfirmasi booking + pembayaran -->
        <div style="width:500px; margin:30px auto; padding:20px; background:white; border-radius:10px; box-shadow:0px 2px 8px rgba(0,0,0,0.1);">
            <h2>Booking & Pembayaran Berhasil!</h2>
            <p><b>Nama:</b> <?= htmlspecialchars($dataPembayaran['nama']) ?></p>
            <p><b>Studio:</b> <?= $dataPembayaran['studio']->nama ?></p>
            <p><b>Tanggal:</b> <?= htmlspecialchars($dataPembayaran['tanggal']) ?></p>
            <p><b>Jam:</b> <?= htmlspecialchars($dataPembayaran['jam']) ?></p>
            <p><b>Metode Pembayaran:</b> <?= htmlspecialchars($dataPembayaran['metode']) ?></p>
            <p style="color:green; font-weight:bold;">Status: Lunas ✅</p>
            <a href="index.php" style="display:inline-block; margin-top:10px; padding:10px 15px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;">Kembali ke Daftar</a>
        </div>

    <?php elseif (isset($dataBooking)): ?>
        <!-- Step 2: Form pembayaran -->
        <div style="width:500px; margin:30px auto; padding:20px; background:white; border-radius:10px; box-shadow:0px 2px 8px rgba(0,0,0,0.1);">
            <h2>Pembayaran <?= $dataBooking['studio']->nama ?></h2>
            <p>Total Bayar: <b>Rp <?= number_format($dataBooking['studio']->harga,0,",",".") ?></b></p>
            <form method="post">
                <input type="hidden" name="nama" value="<?= htmlspecialchars($dataBooking['nama']) ?>">
                <input type="hidden" name="tanggal" value="<?= htmlspecialchars($dataBooking['tanggal']) ?>">
                <input type="hidden" name="jam" value="<?= htmlspecialchars($dataBooking['jam']) ?>">
                <input type="hidden" name="studioId" value="<?= $dataBooking['studio']->id ?>">
                <label>Pilih Metode Pembayaran</label><br>
                <select name="metode" required style="width:100%; padding:8px; margin:8px 0;">
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="e-Wallet">e-Wallet (OVO, Gopay, DANA)</option>
                    <option value="COD">Bayar di Tempat (COD)</option>
                </select><br>
                <button type="submit" name="step2" style="padding:10px 15px; background:#4CAF50; color:white; border:none; border-radius:5px;">Bayar</button>
            </form>
        </div>

    <?php elseif ($studio): ?>
        <!-- Step 1: Form booking -->
        <div style="width:500px; margin:30px auto; padding:20px; background:white; border-radius:10px; box-shadow:0px 2px 8px rgba(0,0,0,0.1);">
            <h2>Booking <?= $studio->nama ?></h2>
            <form method="post">
                <label>Nama Pemesan</label><br>
                <input type="text" name="nama" required style="width:100%; padding:8px; margin:8px 0;"><br>
                <label>Tanggal</label><br>
                <input type="date" name="tanggal" required style="width:100%; padding:8px; margin:8px 0;"><br>
                <label>Jam</label><br>
                <input type="time" name="jam" required style="width:100%; padding:8px; margin:8px 0;"><br>
                <button type="submit" name="step1" style="padding:10px 15px; background:#4CAF50; color:white; border:none; border-radius:5px;">Lanjut Pembayaran</button>
            </form>
        </div>
    <?php else: ?>
        <p style="text-align:center; color:red;">Studio tidak ditemukan!</p>
    <?php endif; ?>
</body>
</html>
