<html>
<head>
    <title>Tipe Data</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #fff0f6;
            font-family: Arial, sans-serif;
        }

        /* Animasi goyang lucu */
        @keyframes cuteFloat {
            0% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0); }
        }

        table {
            border-collapse: collapse;
            width: 320px;
            background: #ffe6f2;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(255, 150, 200, 0.35);
            animation: cuteFloat 3s ease-in-out infinite;
        }

        th {
            background: #ffb3d9;
            padding: 12px;
            font-size: 20px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ffcce6;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .icon {
            font-size: 22px;
            margin-right: 6px;
        }
    </style>
</head>

<body>

<?php
$nama = "Alea Sakila";
$alamat = "KP Bungbang RT 01 RW 13";
$ttl = "02 September 2008";
$no_telpon = "083827572543";
?>

<table>
    <tr>
        <th colspan="2"><span class="icon">🌸</span>Data Diri</th>
    </tr>
    <tr>
        <td>Nama</td>
        <td><?php echo $nama; ?></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td><?php echo $alamat; ?></td>
    </tr>
    <tr>
        <td>TTL</td>
        <td><?php echo $ttl; ?></td>
    </tr>
    <tr>
        <td>No. Telepon</td>
        <td><?php echo $no_telpon; ?></td>
    </tr>
</table>

</body>
</html>