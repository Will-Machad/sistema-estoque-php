<?php		
	include_once ('conexao.php');
					
	//criando variaveis que vao receber formulario
					
	$nome = $_POST['nome'];
	$senha = $_POST['senha'];
					
	//inserindo dados no banco
					
	$insere = mysqli_query($conexao, "insert into usuario (nome,senha) values ('$nome', '$senha');") or die("erro ao inserir o paciente");

?>
<html>
<head>
 <!-- <link rel="stylesheet" href="estilo.css"> -->
</head>
	<body>
		
		
		<form action = "cadastrar.php" method = "POST">
		  <div class="principal">
			<div id="titulo">
			  <h1>Cadastro de usuarios</h1>
			</div>
			<div class="informacao">
				
				<label for="nome">Nome:</label>
				<input type="text" name="nome">

				<labeel for="senha" >Senha:</label>
				<input type="password" name="senha">

				<input type="submit" value="Cadastrar">
				
		
		</form>		
		  </div>
	</body>
</html>

