<?php
include_once('Conexao.php');
include_once('Produto.php');
class Estoque {

    public function addProduto($produto) {

        global $conexao;
    
        $nome = $produto->getNome();
        $quantidade = $produto->getQuantidade();
        $valor = $produto->getValor();
    
        mysqli_query(
            $conexao,
            "INSERT INTO produto (nome, quantidade, valor)
             VALUES ('$nome', '$quantidade', '$valor')"
        ) or die(mysqli_error($conexao));
    }

    public function updateProdutoPorId($id, $quantidade) {

        global $conexao;
    
        mysqli_query(
            $conexao,
            "UPDATE produto
             SET quantidade = $quantidade, valor = valor
             WHERE id = $id"
        ) or die(mysqli_error($conexao));
    }

    public function listarProdutos(){
        
        global $conexao;
    
       $lista = mysqli_query(
            $conexao,
            "SELECT *
            FROM produto"
        ) or die(mysqli_error($conexao));

       return $lista;

    }

    public function excluirProduto($id) {

        global $conexao;
    
        mysqli_query(
            $conexao,
            "DELETE FROM produto WHERE id = $id"
        ) or die(mysqli_error($conexao));
    }
}
?>