<?php
// Nilai input (bisa diubah atau nanti pakai form)
$r = 7; // jari-jari
$s = 10; // garis pelukis

// Nilai phi
$phi = pi();

// Rumus
$luas_alas = $phi * $r * $r;
$luas_permukaan = ($phi * $r * $r) + ($phi * $r * $s);

// Output
echo "Jari-jari (r) = $r <br>";
echo "Garis pelukis (s) = $s <br><br>";

echo "Luas Alas = π × r² = $luas_alas <br>";
echo "Luas Permukaan = π × r² + π × r × s = $luas_permukaan";
?>