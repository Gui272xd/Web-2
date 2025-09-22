<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="css/estilologin.css">
</head>

<body>
    <div id="principal">
        <header id="topo">
            <a href="index.php" id="logo"> </a>

            <nav id="menu">
                <ul>
                    <li>
                        <a href="index.php" id="btn_menu">Home</a>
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




        </header>
        <section id="corpo">
            <div id="campologin">
                <form action="verifica.php" method="get">
                    <label for="email">Endereço de email:</label><br>
                    <input id="email" type="text" required><br>
                    <br>
                    <label for="senha">Senha:</label><br>
                    <input type="password" name="" id="senha" required><br>
                    <input id="btnlogin" type="submit" value="Entrar" >
                    <a id="btncadastrar" href="cadastro.php">Criar Nova Conta</a>
                </form>
            </div>
        </section>
    </div>

</body>

</html>