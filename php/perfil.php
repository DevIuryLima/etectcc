<?php
    session_start();
    print_r($_SESSION);


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Perfil</title>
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
            <a href="inicial.php">Inicio</a>
            <a href="#">Amigos</a>
            <a href="#">Equipes</a>
            <a href="#">Campeonatos</a>
        </nav>

        <nav class="nav2">
            <button>Mensagens</button>
            <a href="php/sair.php"><button> Sair  </button></a>
        </nav>

    </header>

        <!-- Barra Lateral -->
        <div class="card">
            <div class="img">
                <a href = "pagina_perfil.php">
                <img class="foto" src= <?php echo "img/".$imagem ?> alt="foto">
                </a>
            </div>
            <div class="nome"> <?php echo "<h2> $nome </h2>" ?> </div>
            <div class="lll">
                <a href="">Amigos</a>
                <a href="">Equipes</a>
                <a href="">Campeonatos</a>
                <a href="">Historico</a></div>
            </div>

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