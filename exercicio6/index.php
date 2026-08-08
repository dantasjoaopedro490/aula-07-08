<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $celsius = (float)$_POST['celsius'];
    $fahrenheit = ($celsius * 9 / 5) + 32;
    $resultado = $celsius . '°C equivale a ' . $fahrenheit . '°F.';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>6. Celsius para Fahrenheit</h1>
    <form method="post">
        <label>Temperatura em °C <input type="number" step="any" name="celsius" required></label>
        <button type="submit">Converter</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
