<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raio = (float)$_POST['raio'];
    $area = pi() * $raio * $raio;
    $resultado = "A área do círculo é $area.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4</title>
</head>
<body>
    <h1>4. Área do círculo</h1>
    <form method="post">
        <label>Raio <input type="number" step="any" name="raio" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
