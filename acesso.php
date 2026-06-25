
<?php

// Iniciando uma ligacao com o banco de dados

include_once("conexao.php");
?>

<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>Login</title>
       
    </head>
    <body>
        <?php

            // Variaveis para receber dados do formulario

            $usuario = $_POST['usuario'];
            $senha = $_POST['senha'];

            // Query que ira realizar o comando com o banco de dados

            $consulta = mysqli_query($conexao,"SELECT nome,senha FROM usuario WHERE nome = '$usuario' AND senha = '$senha'")
                                               or die (mysqli_error($conexao));

            $linhas = mysqli_num_rows($consulta);


            // Ira verificar se foi encontrado algum resultado no registro
            
            if($linhas == 0){
                echo "Usuario ou senha incorretos";
            }else{
                echo "Bem Vindo $usuario";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'home.html';
                    }, 2000); // 2000 ms = 2 segundos
                </script>";
                }

            
        ?>
    </body> 
</html>