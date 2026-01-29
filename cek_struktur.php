<?php
include 'koneksi.php';

echo "<h2>Daftar Tabel di db_siakad:</h2>";
$result = mysqli_query($conn, "SHOW TABLES");

if (mysqli_num_rows($result) > 0) {
    echo "<ul>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "Wah, tabelnya belum ada atau belum terpindah!";
}
