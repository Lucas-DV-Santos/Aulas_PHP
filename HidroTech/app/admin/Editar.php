<?php session_start();
require_once("../../includes/dao/MedicaoDAO.php");
require_once("../../includes/dao/UsuarioDAO.php");
    $medicaoDAO = new MedicaoDAO();
    $medicao = $medicaoDAO->GetMedicao();
    $medicao2 = new MedicaoDAO();
    $medicao2 = $medicaoDAO->Get10Medicao();

    $usuarios = new UsuarioDAO();
    $listar = $usuarios->listar();

    $usuarioSelecionado = null;

if (isset($_POST['usuario'])) {
    $id = $_POST['usuario'];

    $usuarioSelecionado = $usuarios->procurarID($id);
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADM</title>
    <link rel="stylesheet" href="../../assets/css/app/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="editar.css">
    <script src="../../assets/js/app/grafico.js" defer></script>
    <script src="../../assets/js/app/adm.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="mo_body">

    <main class="mo_main">
        <nav class="    mo_sidebar">
            <div class="mo_logo">
                <img src="../../assets/img/site/logo_hidrotech_horizontal.png" alt="Logo">
            </div>
            <ul class="mo_nav-links">
        
                    <li class="mo_nav-item_Active">
                        <div class="DivItem">
                            <a href="#" onclick="mostrarInicio()">
                                <span class="mo_icon"><i class="fa-solid fa-house"></i></span>
                                <span class="mo_text">Início</span>
                            </a>
                        </div>
                    </li>
        
        
                    <li class="mo_nav-item">
                        <div class="DivItem">
                            <a href="#">
                                <span class="mo_icon"><i class="fa-regular fa-bell"></i></span>
                                <span class="mo_text">Notificação</span>
                            </a>
                        </div>
                    </li>

                    <li class="mo_nav-item">
                        <div class="DivItem">
                            <a href="#" onclick="mostrarCadastro()">
                                <span class="mo_icon"><i class="fa-solid fa-database"></i></span>
                                <span class="mo_text">ADM - CADASTRO</span>
                            </a>
                        </div>
                    </li>

                    <li class="mo_nav-item">
                        <div class="DivItem">
                            <a href="Editar.php">
                                <span class="mo_icon"><i class="fa-solid fa-database"></i></span>
                                <span class="mo_text">ADM - EDITAR</span>
                            </a>
                        </div>
                    </li>

                    <li class="mo_nav-item">
                        <div class="DivItem">
                            <a href="Excluir.php">
                                <span class="mo_icon"><i class="fa-solid fa-database"></i></span>
                                <span class="mo_text">ADM - EXCLUIR</span>
                            </a>
                        </div>
                    </li>
        
            </ul>
        </nav>
        <nav>
            <div class="conteiner" id="conteudo">
                    <div class="procurarGRID">
                        <div class="procurarUsuario">
                            <div>
                                <form action="#" method="post">
                                    <label for="" class="texto_localizar"><h2>Localizar Usuário</h2></label>
                                    <select name="usuario" class="selectusuario">
                                        <?php 
                                            foreach ($listar as $dados) {
                                        ?>

                                        <option value="<?php echo $dados['id'];?>">
                                            <?php echo $dados['nome']; ?>
                                        </option>

                                        <?php
                                            }
                                        ?>
                                    </select>
                                    <button type="submit">SELECIONAR</button>
                                </form>
                            </div>
                        </div>

                        <div class="editarUsuario">
    <h2>Editar Usuário</h2>

    <form action="Atualizar.php" method="post" class="formEditar">

        <div class="campoEditar">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Nome do usuário" value="<?php echo $usuarioSelecionado != null ? $usuarioSelecionado['nome'] : ''; ?>">
        </div>

        <div class="campoEditar">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="E-mail do usuário" value="<?php echo $usuarioSelecionado != null ? $usuarioSelecionado['email'] : ''; ?>">
        </div>

        <div class="campoEditar">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Nova senha" value="<?php echo $usuarioSelecionado != null ? $usuarioSelecionado['senha'] : ''; ?>">
        </div>

        <div class="campoEditar">
            <label for="acesso">Nível de acesso</label>
            <select name="acesso" id="acesso">
                <option value="mor" <?php echo ($usuarioSelecionado['acesso'] ?? '') == 'mor' ? 'selected' : ''; ?>>Morador</option>
                <option value="man" <?php echo ($usuarioSelecionado['acesso'] ?? '') == 'man' ? 'selected' : ''; ?>>Manutenção</option>
                <option value="adm" <?php echo ($usuarioSelecionado['acesso'] ?? '') == 'adm' ? 'selected' : ''; ?>>Administrador</option>
            </select>
        </div>
        
        <input type="hidden" value="<?php echo $usuarioSelecionado['id'] ?? ''; ?>" name="id">

        <div class="botoesEditar">
            <button type="submit" class="btnSalvar">SALVAR ALTERAÇÕES</button>
            <button type="reset" class="btnLimpar">LIMPAR</button>
        </div>

    </form>
</div>
                </div>
                
            </div>
        </nav>
    </main>
    <script>
        const dadosMedicoes = <?php echo json_encode($medicao2); ?>;
    </script>
</body>
</html>