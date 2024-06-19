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

    //Ler posts do banco
    $post = new Post();
    $erro="";
    if(isset($_GET['id'])){
        $row = $post->lerPostEspecifico($_GET['id']);
        if(!$row){
            $erro= 'Post não encontrado!';
        }else{
            if($row['usuarioId'] != $_SESSION['champions_id']){
                $erro = "<h3>Você não tem permissão para realizar esta ação!</h3>";
            }
        }
    }else{
        $erro= 'Post não encontrado!';
    }

    //SE ALGO FOI POSTADO
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $post->deletarPost($_POST['postId']);
        header("Location: perfil.php");
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Post</title>
</head>
<body>

<div class="container">
    <!-- Barra Lateral -->
    <?php
    include("barraLateral.php");
    ?>
    
    <!-- Formulário de apagar post -->
    <div id="postDelete">
        <form method="post">
            <h2>DELETAR POST</h2><br>
            <?php if($erro != ""){
                echo $erro;
            }else{
            echo "Tem certeza que deseja deletar este post? <br><br><br>"; 
            
            $user = new Usuario();
            $rowUsuario = $user->lerUsuario($row['usuarioId']);
            include("post_deletar.php");
            echo "<input type='hidden' name='postId' value='$row[postId]'>
            <input id='btnDelete' type='submit' value='Deletar'>";
            }
            ?>
            
            <br><br>

        </form>
    </div>
</div>  

</body>
</html>