<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $preco = (float)$_POST['preco'];
    $porcentagem = (float)$_POST['porcentagem'];
    $desconto = $preco * ($porcentagem / 100);
    $precoFinal = $preco - $desconto;
    $resultado = "Desconto: $desconto<br>Preço final: $precoFinal";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7</title>
</head>
<body>
    <h1>7. Desconto de produto</h1>
    <form method="post">
        <label>Preço <input type="number" step="any" name="preco" required></label>
        <label>Desconto (%) <input type="number" step="any" name="porcentagem" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
