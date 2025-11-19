<html>

<head>
    <title>data komentar</title>
</head>

<body>
    <?php
        $nama = $_POST ['nama'];
        $email = $_POST ['email'];
        $komentar = $_POST ['komentar'];
        ?>
    <h1>Data komentar anda</h1>
    <hr>
    Nama anda : <?php echo $nama; ?> <br>
    Email anda : <?php echo $email; ?> <br>
    Komentar : <?php echo $komentar; ?> <br>
    <a href="inputkomentar.php"> INPUT DATA LAGI </a>
</body>

</html>