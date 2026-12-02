<?php
    require_once("../../includes/dao/UsuarioDAO.php");

    $id = $_POST["id"];
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $acesso = $_POST["acesso"];


    $alterar = new UsuarioDAO();
    $updeitar = $alterar->atualizar($id, $nome, $email, $senha, $acesso);

    header("Location: sucesso.php");
    exit;   
?>