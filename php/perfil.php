<?php
    session_start();
    include("Classes/Login.class.php");
    include("Classes/Usuario.class.php");

    //Checar Login
    if(isset($_SESSION['champions_id']) && is_numeric($_SESSION['champions_id'])){
        $id = $_SESSION['champions_id'];
        $login = new Login();
        $resultado = $login->check_login($id);

        if($resultado){
            //Ler dados do usuário
            $usuario = new Usuario();
            $dados_usuario = $usuario->lerDados($id);

            if(!$dados_usuario){
                header("Location:login.php");
                die(); 
            }
        }else{
            $nome = $dados_usuario[3];
            $sobrenome = $dados_usuario[4];
            $genero = $dados_usuario[5];
            $imagem = $dados_usuario[8];
            $biografia = $dados_usuario[9];
        }
    }else{
        header("Location:login.php");
        die();
    }
    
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
            <a href="deslogar.php"><button> Sair  </button></a>
        </nav>

    </header>

        <!-- Barra Lateral -->
        <div class="card">
            <div class="img">
                <a href = "pagina_perfil.php">
                <img class="foto" src= <?php echo "img/".$dados_usuario[8] ?> alt="foto">
                </a>
            </div>
            <div class="nome"> <?php echo "<h2> $dados_usuario[3] ". $dados_usuario[4] ." </h2>" ?> </div>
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