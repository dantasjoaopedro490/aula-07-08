<?php
if(isset($_POST['valor1']) && isset($_POST['valor2'])){
$valor1 = $_POST['valor1'];
$valor2 = $_POST['valor2'];
$resultado = $valor1 + $valor2;
echo"A soma do valor1: ".$valor1."mais a soma do valor2: ".$valor2."é: ".$resultado;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="post">
        <label>Digite um valor 1:</label>
        <input type="text" name="valor1">
        <label>Digite um valor 2:</label>
        <input type="text" name="valor2">
        <button type="submit">Valor</button>


    </form>
</body>
</html>