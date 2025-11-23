<?php
    $server = "localhost";
    $user = "root";
    $pass = "";
    $bd = "cadastro";

    $conexao = mysqli_connect($server, $user, $pass, $bd);
    if (!$conexao) {
        die("Erro ao conectar: " . mysqli_connect_error());
    }
?>
