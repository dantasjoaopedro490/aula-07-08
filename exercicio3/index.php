<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $base = (float)$_POST['base'];
    $altura = (float)$_POST['altura'];
    $area = $base * $altura;
    $resultado = "A área do retângulo é $area.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3</title>
</head>
<body>
    <h1>3. Área do retângulo</h1>
    <form method="post">
        <label>Base <input type="number" step="any" name="base" required></label>
        <label>Altura <input type="number" step="any" name="altura" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
