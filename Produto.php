<?php 
class Produto {

private $id;    
private $nome;
private $quantidade;
private $valor;

public function __construct($nome, $quantidade, $valor) {
    $this->nome = $nome;
    $this->quantidade = $quantidade;
    $this->valor = $valor;
}

public function getId(){
    return $this->id;
}
public function setId($id){
    $this->id = $id;
}

public function getNome(){
    return $this->nome;
}
public function setNome($nome){
    $this->nome = $nome;
}

public function getQuantidade(){
    return $this->quantidade;
}
public function setQuantidade($quantidade){
    $this->quantidade = $quantidade;
}

public function getValor(){
    return $this->valor;
}
public function setValor($valor){
    $this->valor = $valor;
}


}
?>