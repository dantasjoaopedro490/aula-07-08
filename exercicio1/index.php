<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n1 = (float)$_POST['n1'];
    $n2 = (float)$_POST['n2'];
    $soma = $n1 + $n2;
    $dezPorcento = $soma * 0.10;
    $resultado = "A soma é $soma e 10% desse valor é $dezPorcento.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>1. Soma e 10%</h1>
    <form method="post">
        <label>Número 1 <input type="number" step="any" name="n1" required></label>
        <label>Número 2 <input type="number" step="any" name="n2" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
