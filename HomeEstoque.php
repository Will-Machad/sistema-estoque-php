<?php
include_once('Conexao.php');

$resultado = mysqli_query($conexao, "SELECT * FROM produto");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Estoque</title>
</head>
<body>

<h2>Produtos em Estoque</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Quantidade</th>
        <th>Valor</th>
    </tr>

    <?php while($produto = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $produto['id'] ?></td>
            <td><?= $produto['nome'] ?></td>
            <td><?= $produto['quantidade'] ?></td>
            <td>R$ <?= $produto['valor'] ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>