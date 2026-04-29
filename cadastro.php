<?php
include("conexao.php");

if(isset($_POST['nome'])){
    $nome = $_POST['nome'];
    $tel = $_POST['telefone'];

    $sql = "INSERT INTO contatos (nome, telefone) VALUES ('$nome', '$tel')";
    mysqli_query($conexao, $sql);
    header("location: index.php");
}
?>

<h1>Cadastrar</h1>
<form method="post">
    Nome: <input type="text" name="nome"><br>
    Telefone: <input type="text" name="telefone"><br>
    <input type="submit" value="Salvar">
</form>
<a href="index.php">Voltar</a>