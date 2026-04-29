<?php
include("conexao.php");

$id = $_GET['id'];

// Puxa os dados do contato selecionado
$consulta = mysqli_query($conexao, "SELECT * FROM contatos WHERE id = $id");
$dados = mysqli_fetch_array($consulta);

// Se clicar em atualizar, salva as mudanças
if(isset($_POST['nome_novo'])){
    $nome_n = $_POST['nome_novo'];
    $tel_n = $_POST['tel_novo'];

    mysqli_query($conexao, "UPDATE contatos SET nome='$nome_n', telefone='$tel_n' WHERE id = $id");
    header("location: index.php");
}
?>

<h1>Editar Contato</h1>
<form method="post">
    Nome: <input type="text" name="nome_novo" value="<?php echo $dados['nome']; ?>"><br>
    Telefone: <input type="text" name="tel_novo" value="<?php echo $dados['telefone']; ?>"><br>
    <input type="submit" value="Atualizar">
</form>
<a href="index.php">Cancelar</a>