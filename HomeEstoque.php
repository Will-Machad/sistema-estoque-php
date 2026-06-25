<?php
include_once('Conexao.php');
include_once('Estoque.php');
include_once('Produto.php');

$estoque = new Estoque();

if (isset($_POST['addProduto'])) {

    $produto = new Produto(
        $_POST['nome'],
        $_POST['quantidade'],
        $_POST['valor']
    );

    $estoque->addProduto($produto);
}

if (isset($_POST['updateProduto'])) {

    $estoque->updateProdutoPorId(
        $_POST['id'],
        $_POST['quantidade']
    );
}

if (isset($_POST['excluirProduto'])) {

    $estoque->excluirProduto($_POST['id']);
}
$resultado = $estoque->listarProdutos();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Estoque</title>
    <link rel="stylesheet" type="text/css" href="estilo.css">
</head>
<body>
    <div class="homeEstoque">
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

        <div class="addProduto">
            <h1>Adicionar Produto</h1>
            <form action="HomeEstoque.php" method="POST">
                <label for="addNome">nome</label>
                <input type="text" name="nome" id="addNome">
                <label for="addQuantidade">quantidade</label>
                <input type="number" name="quantidade" id="addQuantidade">
                <label for="addValor">valor</label>
                <input type="number" name="valor" id="addValor" step="0.01">
                <button type="submit" name="addProduto">Adicionar Produto</button>  
            </form>
            

        </div>
        <div class="ExcluirProduto">
            <h1>Excluir Produto</h1>
            <form action="HomeEstoque.php" method="POST">
                <label for="excluirId">ID do Produto</label>
                <input type="number" name="id" id="excluirId">
                <button type="submit" name="excluirProduto">Excluir Produto</button>
            </form>
        </div>

        <div class="UpdateProduto">
            <h1>Atualizar Produto</h1>
            <form action="HomeEstoque.php" method="POST">
                <label for="updateId">ID do Produto</label>
                <input type="number" name="id" id="updateId">
                <label for="updateQuantidade">Nova Quantidade</label>
                <input type="number" name="quantidade" id="updateQuantidade">
                <button type="submit" name="updateProduto">Atualizar Produto</button>
            </form>
        </div>
    
        
        

        

</body>
</html>