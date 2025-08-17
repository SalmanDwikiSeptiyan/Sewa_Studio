<?php
require_once "classes/Studio.php";

// Dummy data
$studios = [
    new Studio(1, "Studio1", 50000, "Drum standar, Gitar listrik, Bass, Mic standar", "assets/Studio1.jpg"),
    new Studio(2, "Studio2", 100000, "Drum Pearl, Gitar Fender, Mic Shure", "assets/Studio2.jpg"),
    new Studio(3, "Studio3", 200000, "Drum DW, Gitar Gibson Les Paul, Keyboard Korg, Mic Neumann, Akustik kedap", "assets/Studio3.jpg"),
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental Studio</title>
</head>
<body style="font-family:Arial, sans-serif; margin:0; padding:0; background:#f5f5f5;">
    <h1 style="text-align:center; padding:20px; background:#333; color:white;">Daftar Studio</h1>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; padding:20px;">
        <?php foreach ($studios as $studio) { $studio->tampilkanCard(); } ?>
    </div>
</body>
</html>
