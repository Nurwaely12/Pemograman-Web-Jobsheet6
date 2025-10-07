<?php

$pesan = "Saya arek malang";
# ubah variabel $pesan menjadi array degan perintah explode
$pesanPerkata = explode(" ", $pesan);
# ubah setiap kata dalam array menjadi kebalikanya
$pesanPerkata = array_map(fn($pesan) => strrev($pesan), $pesanPerkata);
#gabungkan kembali array menjadi string
$pesan = implode(" ", $pesanPerkata);

echo $pesan . "<br>";
?> 