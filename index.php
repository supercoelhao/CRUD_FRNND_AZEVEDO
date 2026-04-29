<?php

include("conexao.php");

if(isset($_GET['excluir'])){
    $id = $_GET['excluir'];
    mysqli_query($conexao, "DELETE FROM contatos WHERE id = $id");
    header("location: index.php");
}

$sql = "SELECT * FROM contatos";
$resultado = mysqli_query($conexao, $sql);

echo "<h1>Lista de Contatos</h1>";
echo "<a href='cadastro.php'>[ + Novo Contato ]</a><br><br>";

while ($coluna = mysqli_fetch_array($resultado)) {
    echo "Nome: " . $coluna["nome"] . " - ";
    echo "Telefone: " . $coluna["telefone"] . " ";
    echo "<a href='index.php?excluir=".$coluna['id']."'>[Excluir]</a> ";
    echo "<a href='editar.php?id=".$coluna['id']."'>[Editar]</a>";
    echo "<br><hr>";
}
?>