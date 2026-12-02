<?php
require_once __DIR__ . "/../Conexao.php";
Class UsuarioDAO{
   private $conexao;

    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    } 

    public function listar(){
        // Select no banco de dados
        $sql = "SELECT * FROM usuario";
        $comando = $this->conexao->query($sql);
        return $comando->fetchAll(PDO::FETCH_ASSOC);
    }

    public function login($email, $senha, $nome){
        $sql = 'SELECT * FROM usuario WHERE email = :email';

        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(':email', $email);
        $comando->execute();
        return $comando->fetch();
    }

    public function cadastro($nome ,$email, $senha, $acesso){

        $sqlVerifica = "SELECT id FROM usuario WHERE email = :email";
        $stmtVerifica = $this->conexao->prepare($sqlVerifica);
        $stmtVerifica->bindValue(':email', $email);
        $stmtVerifica->execute();

        if ($stmtVerifica->fetch()) {
            header('Location: usuario_ja_cadastrado.php');
            exit();
        }

        $sql = 'INSERT INTO usuario (nome, email, senha, acesso)
                VALUES (:nome, :email,:senha,:acesso)';

        $comando = $this->conexao->prepare($sql);

        $comando->bindValue(':nome', $nome);
        $comando->bindValue(':email', $email);
        $comando->bindValue(':senha', $senha);
        $comando->bindValue(':acesso', $acesso);

        return $comando->execute();
    
}

public function procurarID($id){
    $sql = "SELECT * FROM usuario WHERE id = :id";

    $comando = $this->conexao->prepare($sql);
    $comando->bindValue(":id", $id);
    $comando->execute();

    return $comando->fetch(PDO::FETCH_ASSOC);
}

public function atualizar($id, $nome, $email, $senha, $acesso) {
    $sql = "UPDATE usuario SET nome = :nome, email = :email, senha = :senha, acesso = :acesso WHERE id = :id";
    
    $stmt = $this->conexao->prepare($sql); 
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':senha', $senha); 
    $stmt->bindValue(':acesso', $acesso);
    
    return $stmt->execute();
}
}
?>