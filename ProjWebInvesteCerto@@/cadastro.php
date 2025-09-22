<?php
require_once "banco/ContaDAO.php";
require_once "banco/Conexao.php";

session_start();

if(!isset($_SESSION["investecerto"])){
    $_SESSION["investecerto"] = null;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $senha = $_POST["senha"];

    $conta = new Conta(
        nome:$nome,
        email:$email,
        telefone:$telefone,
        senha:$senha
    );

    try{
        $bd = new ContaDAO();
        $_SESSION["investecerto"] = $bd->salvar($conta);
    }catch(Exception $erro){
        die($erro);
    }
}


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/estilocadastro.css">
</head>

<body>
    <div id="principal">
        <header id="topo">
            <img src="img/logo.jpeg" id="logo" href="index.php">
            <nav id="menu">
                <ul>
                    <li>
                        <a href="index.php" id="btn_menu" href="index.php">Home</a>
                    </li>
                    <li>
                        <a href="sobre-nos.php" id="btn_menu">Sobre Nós</a>
                    </li>
                    <li>
                        <a href="anuncie.php" id="btn_menu">Anunciar imóveis</a>
                    </li>
                    <li>
                        <a href="https://www.whatsapp.com/?lang=pt_BR" id="btn_menu">Contato</a>
                    </li>
                    <li>
                        <a href="https://www.whatsapp.com/?lang=pt_BR" id="btn_menu"> (51) 3014-0005 </a>
                    </li>
                </ul>
            </nav>

            <a href="login.php" id="login">
                Login
            </a>


        </header>
        <section id="corpo">
            <div id="campocadastro">
                <form action="cadastrar" method="post">
                    <h3>Informações da conta</h3>
                    <br>
                    <label for="nome"> Nome:</label><br>
                    <input type="text" name="nome" id="nome" required>
                    <br>
                    <br>
                    <label for="email">Endereço de Email</label><br>
                    <input type="email" name="email" id="email" required>
                    <br>
                    <br>
                    <label for="telefone">Telefone</label><br>
                    <input type="tel" name="telefone" id="telefone" placeholder="*Opcional">
                    <br>
                    <br>
                    <label for="senha">Senha</label><br>
                    <input type="password" name="senha" id="senha" required>
                    <br>
                    <br>
                    <input id="btncadastrar" type="submit" value="Finalizar Cadastro">
                <form>
            </div>
        </section>
    </div>
</body>

</html>