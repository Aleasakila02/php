<html>

<head>
    <title>input komentar</title>
</head>

<body>
    <form action="tampilankomentar.php" method="post">
        <h1>BUKU TAMU</h1>
        komentar dan saran anda sangat kami butuhkan. <br>
        untuk meningkatkan kualitas situs kami.
        <hr>
        <pre>
                Nama anda : <input type="text" name="nama" size="25" maxlength="50">
                Email anda : <input type="text" name="email" size="25" maxlength="50">
                Komentar : <textarea name="komentar" cols="50" rows="5"></textarea>
                <input type="submit" value="kirim"><input type="reset" value="batal">
            </pre>
    </form>
</body>

</html>