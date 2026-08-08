<?php
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $capital = (float)$_POST['capital'];
    $taxa = (float)$_POST['taxa'];
    $tempo = (float)$_POST['tempo'];
    $juros = $capital * ($taxa / 100) * $tempo;
    $montante = $capital + $juros;
    $resultado = "Juros simples: $juros<br>Montante: $montante";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8</title>
</head>
<body>
    <h1>8. Juros simples</h1>
    <form method="post">
        <label>Capital <input type="number" step="any" name="capital" required></label>
        <label>Taxa (%) <input type="number" step="any" name="taxa" required></label>
        <label>Tempo <input type="number" step="any" name="tempo" required></label>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado !== ''): ?>
        <p><strong><?= $resultado ?></strong></p>
    <?php endif; ?>

    <p><a href="../index.php">Voltar para o índice</a></p>
</body>
</html>
