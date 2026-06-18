<?php	
include_once ('conexao.php');
include_once ('Usuario.php');
	
class CadastrarUsuario {	
	
	

    public function cadastrarUsuario($usuario) {

		global $conexao;
	
		$nome = $usuario->getNome();
		$senha = $usuario->getSenha();
	
		mysqli_query(
			$conexao,
			"INSERT INTO usuario (nome, senha)
			 VALUES ('$nome', '$senha')"
		) or die(mysqli_error($conexao));
		
	}	
					
	
}

?>
<html>
<head>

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

