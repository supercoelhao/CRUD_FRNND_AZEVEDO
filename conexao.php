<?php
$servidor = "127.0.0.1";
$usuario = "root";
$senha = "";
$banco = "aula";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if(!$conexao) {
    die("Erro: " . mysqli_connect_error());
}
?>