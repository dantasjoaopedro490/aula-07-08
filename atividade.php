<?php
//soma//
if(isset($_POST['valor1']) && isset($_POST['valor2'])){
$valor1 = $_POST['valor1'];
$valor2 = $_POST['valor2'];
$resultado = $valor1 + $valor2;
echo"A soma do valor1: ".$valor1."mais a soma do valor2: ".$valor2."é: ".$resultado;
}
//subtracao//
if(isset($_POST['valor3']) && isset($_POST['valor4'])){
$valor3 = $_POST['valor3'];
$valor4 = $_POST['valor4'];
$resultado = $valor3 - $valor4;
echo"A subtração do valor3: ".$valor3."subtraindo do valor4: ".$valor4."é: ".$resultado;
}
//divisao//
if(isset($_POST['valor5']) && isset($_POST['valor6'])){
$valor5 = $_POST['valor5'];
$valor6 = $_POST['valor6'];
$resultado = $valor5 / $valor6;
echo"A divisão do valor5: ".$valor5."dividido do valor6: ".$valor6."é: ".$resultado;
}
//multiplicacao//
if(isset($_POST['valor7']) && isset($_POST['valor8'])){
$valor7 = $_POST['valor7'];
$valor8 = $_POST['valor8'];
$resultado = $valor7 * $valor8;
echo"A multiplicação do valor7: ".$valor7."vezes o valor8: ".$valor8."é: ".$resultado;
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