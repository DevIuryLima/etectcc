<?php
    session_start();
    include("Classes/Login.class.php");
    include("Classes/Usuario.class.php");
    include("Classes/Post.class.php");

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

    //Add post no banco de dados
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $post = new Post();
        $id = $_SESSION['champions_id'];
        $resultado = $post->criarPost($id, $_POST);

        if($resultado == ""){
            header("Location: perfil.php");
            die();
        }else{
        echo "<div>";
        echo "<script>alert('$resultado')</script>";
        echo "</div>";}
        
    }

    //Ler posts do banco
    $post = new Post();
    $id = $_SESSION['champions_id'];
    $posts = $post->lerPost($id);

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
                <img class="foto" src= <?php echo $dados_usuario[8] ?> alt="foto">
                </a>
            </div>
            <div class="nome"> <?php echo "<h2> $dados_usuario[3] ". $dados_usuario[4] ." </h2>" ?> </div>
            <div class="lll">
                <a href="">Amigos</a>
                <a href="">Equipes</a>
                <a href="">Campeonatos</a>
                <a href="">Historico</a></div>
            </div>

        <!-- Formulário de posts -->
        <div>
            <form method="post">
            <textarea name="post" id="post" placeholder="..."></textarea>
            <input id="btnPost" type="submit" value="Postar">
            </form>
        </div>

        <!-- Área de posts -->
        <div id="area_posts">
            <div>
                <div>
                    <?php
                        if($posts){
                            foreach($posts as $row){
                                #codigo...
                                $usuario = new Usuario();
                                $rowUsuario = $usuario->lerUsuario($row['usuarioId']);

                                include("post.php");
                            }
                        }
                        
                    ?>
                </div>
            </div>
        </div>

    </div>
</body>
</html>