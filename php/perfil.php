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
    //Add post no banco de dados
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $post = new Post();
        $id = $_SESSION['champions_id'];
        $resultado = $post->criarPost($id, $_POST, $_FILES);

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
    <link rel="stylesheet" href="/css/estiloPrincipal.css">
    <link rel="stylesheet" href="/css/inicial.css">
    <link rel="stylesheet"href="/css/perfil.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script defer src="js/inicial.js"></script>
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
            <a href="index.php">Inicio</a>
            <a href="amigos.php">Amigos</a>
            <a href="equipes.php">Equipes</a>
            <a href="campeonatos.php">Campeonatos</a>
        </nav>

        <nav class="nav2">
            <button>Mensagens</button>
            <a href="deslogar.php"><button> Sair  </button></a>
        </nav>

    </header>

        <!-- Barra Lateral -->
        <?php
        include("barraLateral.php");
        ?>

        <!-- Formulário de posts -->
        <div id="form_post">
            <form method="post" enctype="multipart/form-data">
            <textarea name="post" id="post" placeholder="..."></textarea>
            <input type="file" name="file">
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

</body>
</html>