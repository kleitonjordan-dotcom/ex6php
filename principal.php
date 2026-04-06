<?php
    $dolar = $_POST["n1"];
    $taxa = 5.15;

    $real = $dolar * $taxa;
    echo "<h2> valor em reais: R$ " . $real;
?>