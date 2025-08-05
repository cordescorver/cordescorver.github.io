<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="resultado.css">
</head>
<body>
<?php
$acordes = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];

$acordeOriginal = strtoupper(trim($_POST['chord']));
$tonos = (int) $_POST['tonos'];

if (!in_array($acordeOriginal, $acordes)) {
    echo "<h2>Error: El acorde ingresado no es válido.</h2>";
    exit;
}

$indiceOriginal = array_search($acordeOriginal, $acordes);
$totalAcordes = count($acordes);
$indiceNuevo = ($indiceOriginal + $tonos) % $totalAcordes;

if ($indiceNuevo < 0) {
    $indiceNuevo += $totalAcordes;
}

$acordeConvertido = $acordes[$indiceNuevo];

echo "<h1>Conversión de Acordes</h1>";
echo "<p>Acorde original: <strong>$acordeOriginal</strong></p>";
echo "<p>Tonos desplazados: <strong>$tonos</strong></p>";
echo "<p>Nuevo acorde: <strong>$acordeConvertido</strong></p>";
?>
</body>
</html>