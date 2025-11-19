<?php
// Data satu siswa (bisa kamu ubah sendiri)
$nama  = "aleaaa sakilaa";
$nis   = "12345678";
$kelas = "XII RPL";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Siswa Imut 💕</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Quicksand:wght@500&display=swap');

    body {
        font-family: 'Quicksand', sans-serif;
        background-color: #fff7fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card {
        background: #ffe6f0;
        border: 3px solid #ffb6c1;
        border-radius: 20px;
        padding: 25px 40px;
        box-shadow: 0 0 20px rgba(255, 182, 193, 0.4);
        text-align: center;
        width: 320px;
        position: relative;
    }

    .card::before {
        content: "🌸";
        font-size: 40px;
        position: absolute;
        top: -25px;
        left: calc(50% - 20px);
        background: #fff7fa;
        padding: 5px;
        border-radius: 50%;
    }

    h2 {
        color: #ff5c8d;
        margin-bottom: 15px;
        font-family: 'Poppins', sans-serif;
    }

    p {
        font-size: 16px;
        color: #555;
        background: #fff;
        margin: 8px 0;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #ffd1dc;
    }

    span {
        color: #ff69b4;
        font-weight: 600;
    }

    .footer {
        margin-top: 12px;
        font-size: 13px;
        color: #999;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2>💖 Data Siswa 💖</h2>
        <p><span>Nama :</span> <?= $nama; ?></p>
        <p><span>NIS :</span> <?= $nis; ?></p>
        <p><span>Kelas :</span> <?= $kelas; ?></p>
        <div class="footer">✨ Tetap semangat belajar ya! ✨</div>
    </div>

</body>

</html>