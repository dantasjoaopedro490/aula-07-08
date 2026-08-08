<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n1 = (float)$_POST['nota1'];
    $n2 = (float)$_POST['nota2'];
    $n3 = (float)$_POST['nota3'];
    $media = ($n1 + $n2 + $n3) / 3;
    $resultado = "A média aritmética é $media.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5</title>
</head>
<body>
    <h1>5. Média aritmética</h1>
    <form method="post">
        <label>Nota 1 <input type="number" step="any" name="nota1" required></label>
        <label>Nota 2 <input type="number" step="any" name="nota2" required></label>
        <label>Nota 3 <input type="number" step="any" name="nota3" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
