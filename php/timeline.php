<?php
    session_start();
    require("Classes/Login.class.php");
    require("Classes/Usuario.class.php");
    require("Classes/Post.class.php");

    //isset($_SESSION['champions_id']);
    $login = new Login();
    $dados_usuario = $login->check_login($_SESSION['champions_id']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linha do Tempo</title>
</head>
<body>

<div class="container">
    <header class="cab">

        <!-- Barra do topo -->
        <form action="/pesquisar">
            <input type="text" name="pesquisa" placeholder="Digite sua pesquisa">
            <button type="submit">Pesquisar</button>
        </form> 

        <nav class="nav">
            <a href="index.php">Inicio</a>
            <a href="amigos.php">Amigos</a>
            <a href="equipes.php">Equipes</a>
            <a href="campeonatos.php">Campeonatos</a>
        </nav>

        <nav class="nav2">
            <button>Mensagens</button>
            <a href="php/sair.php"><button> Sair  </button></a>
        </nav>

    </header>

        <!-- Barra Lateral -->
        <?php
        include("barraLateral.php");
        ?>

        <!-- Área de posts e campeonatos -->
        <div>
            <textarea name="post" id="post" placeholder="..."></textarea>
            <input id="btnPost" type="submit" value="Postar">
        </div>

        <div id="posts">
            <div>
                <img>
            </div>
            <div>
                <div>
                    Post <br><br>
                    <a href="">Curtir</a><a href="">Comentar</a>
                </div>
            </div>
        </div>

    </div>
</body>
</html>