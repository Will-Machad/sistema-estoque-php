<?php
class Usuario {
    private $id;
    private $nome;
    private $senha;

    public function __construct( $nome, $senha) {
        $this->nome = $nome;
        $this->senha = $senha;
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getSenha() {
        return $this->senha;
    }
}
?>