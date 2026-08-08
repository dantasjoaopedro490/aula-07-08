<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = (float)$_POST['a'];
    $b = (float)$_POST['b'];
    $c = (float)$_POST['c'];
    $delta = ($b * $b) - (4 * $a * $c);

    if ($a == 0) {
        $resultado = 'O valor de A não pode ser zero.';
    } elseif ($delta < 0) {
        $resultado = "Discriminante: $delta<br>Não há raízes reais.";
    } elseif ($delta == 0) {
        $raiz = -$b / (2 * $a);
        $resultado = "Discriminante: $delta<br>Raiz dupla: $raiz";
    } else {
        $raiz1 = (-$b + sqrt($delta)) / (2 * $a);
        $raiz2 = (-$b - sqrt($delta)) / (2 * $a);
        $resultado = "Discriminante: $delta<br>Raiz 1: $raiz1<br>Raiz 2: $raiz2";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10</title>
</head>
<body>
    <h1>10. Equação do 2º grau</h1>
    <form method="post">
        <label>A <input type="number" step="any" name="a" required></label>
        <label>B <input type="number" step="any" name="b" required></label>
        <label>C <input type="number" step="any" name="c" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
