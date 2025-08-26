<?php

if ($_SERVER["REQUEST_METHOD"]=="POST") {

    $valor1 = $_POST['valor1'];
    $valor2 = $_POST['valor2'];
    switch ($_POST['operacao']) {
        case '+':
            $resultado = $valor1+$valor2;
            break;
        case '-':
            $resultado = $valor1-$valor2;
            break;
        case '*':
            $resultado = $valor1*$valor2;
            break;
        case '/':
            $resultado = $valor1/$valor2;
            break;
        }
        echo "<h2>Resultado: Hello, World </h2>";
        echo "<a href='index.php'>Voltar</a>";

}

?>