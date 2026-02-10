<?php
$link = mysqli_connect("10.96.3.110", "root", "pepito", "p1docker");

if (!$link) {
    die("Error de conexión: " . mysqli_connect_error());
}

$result = mysqli_query($link, "SELECT * FROM productes");

echo "<h1>Productes</h1>";
echo "<ul>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>{$row['nomarticle']} - {$row['preu']} €</li>";
}

echo "</ul>";

mysqli_close($link);
?>
