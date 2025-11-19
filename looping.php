<center>
    <h3>PERULANGAN FOR IF PHP</h3>
</center>
<?php 
//membuat perulangan dari 1 sampai 10
for ($i=1; $i <=10; $i++
) 
{
    echo $i,"<br/>";
}
?>
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "Perulangan ke-$i <br>";
}
?>
<?php
$i = 1;

while ($i <= 5) {
    echo "Nilai i sekarang: $i <br>";
    $i++;
}
?>
<?php
$i = 1;

do {
    echo "Ini adalah iterasi ke-$i <br>";
    $i++;
} while ($i <= 5);
?>
<?php
$buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

foreach ($buah as $b) {
    echo "Buah: $b <br>";
}
?>
<?php
$hargaBuah = [
    "Apel" => 10000,
    "Jeruk" => 8000,
    "Mangga" => 12000
];

foreach ($hargaBuah as $nama => $harga) {
    echo "Harga $nama adalah Rp$harga <br>";
}
?>