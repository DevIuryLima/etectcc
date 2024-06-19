<?php
    require("Classes/Classes.php");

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

    //Ler Perfil
    if(isset($_GET['id']) && is_numeric( $_GET['id'] )){
        $perfil = new Perfil();
        $dadosPerfil = $perfil->lerPerfil($_GET['id']) ;
        $dados_usuario = $dadosPerfil[0] ;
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
    $id = $dados_usuario['usuarioId'];
    $posts = $post->lerPost($id);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/perfil.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Perfil</title>
</head>
<body>

<div class="container">
    <!-- Barra Lateral -->
    <?php
        include("barraLateral.php");
    ?>

    <!-- Formulário de posts -->
    <div id="form_post">
        <div class="postar">
            <div class="corpo">   
                <div class="img">
                    <?php
                        $imagem ="";
                        if($dados_usuario['genero'] == "Masculino"){
                        $imagem = "../img/user_male.jpg";
                         }elseif($dados_usuario['genero'] == "Feminino"){
                         $imagem = "../img/user_female.jpg";
                        }else {
                        $imagem = "../img/avatarpadrao.png";
                        }
                         if(file_exists($dados_usuario['imagem'])){
                         $imagem = $dados_usuario['imagem'];
                        }
                    ?>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <textarea name="post" id="post" placeholder="..."></textarea>
                
                    <div class="rodape">  
                        <div class="foto"> 
                            <input type="file" name="foto" id="img">
                            <label for="img">Foto</label>
                        </div>
                        <div class="foto"> 
                            <input type="submit" id="post">
                            <label for="post">Publicar</label>
                        </div>
                    </div>  
                </form>
            </div>
            <div id="posts">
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