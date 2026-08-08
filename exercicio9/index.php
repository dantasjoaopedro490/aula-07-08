<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peso = (float)$_POST['peso'];
    $altura = (float)$_POST['altura'];
    $imc = $peso / ($altura * $altura);
    $resultado = "O IMC é $imc.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 9</title>
</head>
<body>
    <h1>9. IMC</h1>
    <form method="post">
        <label>Peso (kg) <input type="number" step="any" name="peso" required></label>
        <label>Altura (m) <input type="number" step="any" name="altura" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
