<?php
    session_start();
    require("Classes/Login.class.php");
    require("Classes/Usuario.class.php");
    require("Classes/Post.class.php");

    //isset($_SESSION['champions_id']);
    $login = new Login();
    $dados_usuario = $login->check_login($_SESSION['champions_id']);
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
    <title>Página de Inicial</title>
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
                <img class="foto" src= <?php echo $dados_usuario[8] ?> alt="foto"></img>
                </a>
            </div>

            <div class="nome"> <?php echo "<h2> $dados_usuario[3] ". $dados_usuario[4] ." </h2>" ?> </div>

        <nav class = "menu-lateral">
            <div class="btn-expandir">
                <i class="bi bi-list"></i>
            </div>

            <ul>
              <div class="img">
                  <a href="pagina_perfil.php"> <img class = "foto" src = <?php echo $dados_usuario[8] ?> alt = "foto"> </a>
              </div>

              <div class="nome">
                  <?php echo "<h2> " . $dados_usuario[3] ." ". $dados_usuario[4] ."</h2>"; ?>
              </div>

                <li class="item-menu">
                    <a href="#">
                        <span class = "icon">
                            <i class="bi bi-house"></i>
                        </span>
                            
                        <span class = "txt-link"> Inicio </span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="amigos.php">
                        <span class = "icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span class = "txt-link"> Amigos </span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="equipes.php">
                        <span class = "icon">
                            <i class="bi bi-heart"></i>
                        </span>

                        <span class = "txt-link"> Equipes</span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="campeonatos.php">
                        <span class = "icon">
                            <i class="bi bi-trophy"></i>
                        </span>

                        <span class = "txt-link"> Campeonatos</span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="historico.php">
                        <span class = "icon">
                            <i class="bi bi-list-check"></i>    
                        </span>

                        <span class = "txt-link"> Historico </span>
                    </a>
                </li>
            </ul>
    </nav> 
    </div>
        <!-- Formulário de posts -->
        <div id="form_post">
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

</body>
</html>