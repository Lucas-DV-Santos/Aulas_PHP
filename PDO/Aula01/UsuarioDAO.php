<?php

require_once("conexao.php");

Class UsuarioDAO {
    // Cria um atributo privado para armazenar a conexão com o banco de dados
    private $conexao;

    // Construtor da classe que recebe a conexão como parâmetro
    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    

    public function buscarPorEmail($email){

        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "email" => $email
        ]);

        return $comandoId->fetch();
    }

    
}
?>