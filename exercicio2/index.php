<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = (float)$_POST['a'];
    $b = (float)$_POST['b'];
    $soma = $a + $b;
    $subtracao = $a - $b;
    $multiplicacao = $a * $b;
    $divisao = ($b != 0) ? $a / $b : 'Não é possível dividir por zero.';
    $resultado = "Soma: $soma<br>Subtração: $subtracao<br>Multiplicação: $multiplicacao<br>Divisão: $divisao";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 2</title>
</head>
<body>
    <h1>2. Operações matemáticas</h1>
    <form method="post">
        <label>Valor A <input type="number" step="any" name="a" required></label>
        <label>Valor B <input type="number" step="any" name="b" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
