<?php include_once ('conexao.php');
	$nome = $_POST['nome'];
	$senha = $_POST['senha'];
	$insere = mysqli_query($conexao, "insert into usuario (nome,senha) values ('$nome', '$senha');") or die("erro ao inserir o paciente");
    header("Location: index.html");
    exit;
	?>