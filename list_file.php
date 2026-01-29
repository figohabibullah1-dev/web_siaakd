<?php
echo "<h2>🔍 System Scan: Folder web_siakad</h2>";

function listFiles($dir)
{
    $ffs = scandir($dir);

    echo '<ul style="font-family: monospace; list-style-type: none;">';
    foreach ($ffs as $ff) {
        if ($ff != '.' && $ff != '..') {
            $path = $dir . '/' . $ff;

            if (is_dir($path)) {
                echo "<li>📂 <b>$ff/</b>";
                listFiles($path); // Rekursif untuk buka folder di dalam folder
                echo "</li>";
            } else {
                echo "<li>📄 $ff</li>";
            }
        }
    }
    echo '</ul>';
}

// Jalankan scan dari root proyek
listFiles('.');
