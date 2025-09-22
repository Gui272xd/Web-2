<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investe Certo</title>
    <link rel="stylesheet" href="css/estiloanuncie.css">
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
            <div id="campoanunciar">
                <label for="estado">Estado:</label><br>
                <input type="text" name="estado" id="estado" placeholder="*" required><br>
                <br>
                <label for="cidadebairro">Cidade e Bairro:</label><br>
                <input type="text" name="cidadebairro" id="cidadebairro" placeholder="*" required><br>
                <br>

                <div id="ruaenum">
                        <label for="rua">Rua:</label><br>
                        <input type="text" name="rua" id="rua" placeholder="*" style="width: 55%;" required>

                        <label for="numerocasa">Numero:</label><br>
                        <input type="tel" name="numerocasa" id="numerocasa" placeholder="*" style="width: 20%;" maxlength="4" required>
                    <br>
                </div>
                

                <br>
                <label for="cep">CEP</label><br>
                <input id="cep" type="tel" name="cep" placeholder="88888-88" pattern="[0-7]{5} [0-9]{2}" maxlength="7" required/><br>
                <br>

        
            </div>
        </section>
    </div>
</body>

</html>