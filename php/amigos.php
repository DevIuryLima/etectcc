<?php
    session_start();
    require("Classes/Login.class.php");
    require("Classes/Usuario.class.php");
    require("Classes/Post.class.php");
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
            header("Location:login.php");
            die();
        }
    }else{
    header("Location:login.php");
    die();
    }
    //Ler amigos do banco
    $usuario = new Usuario();
    $id = $_SESSION['champions_id'];
    $amigos = $usuario->lerAmigos($id);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Amigos</title>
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
            <a href="perfil.php">Inicio</a>
            <a href="amigos.php">Amigos</a>
            <a href="#">Equipes</a>
            <a href="#">Campeonatos</a>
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

        <!-- Área de amigos -->

        <div id="posts">
            <div>
                <img>
            </div>
            <div>
                <div>
                <?php
                        if($amigos){
                            foreach($amigos as $rowAmigo){
                                #codigo...
                                include("usuario.php");
                            }
                        }
                        
                    ?>
                </div>
            </div>
        </div>

    </div>
</body>
</html>