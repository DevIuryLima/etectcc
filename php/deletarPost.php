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
    $erro="";
    if(isset($_GET['id'])){
        $post = new Post();
        $row = $post->lerPostEspecifico($_GET['id']);
        if(!$row){
            $erro= 'Post não encontrado!';
        }
    }else{
        $erro= 'Post não encontrado!';
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/perfil.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Post</title>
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
        <?php
        include("barraLateral.php");
        ?>
        
        <!-- Formulário de posts -->
        <div id="form_post">
            <form method="post">
                <h2>DELETAR POST</h2><br>
                Tem certeza que deseja deletar este post?
                <br><br><br>
                    <?php 
                    echo $row['post']."<br>"; 
                    if (file_exists($row['Img'])){
                    $postImg = $row['Img'];
                    echo "<img src= '$postImg' style='max-width:60%;max-height:60%'>";
                    };?>
                <br><br>
                <input id="btnPost" type="submit" value="Deletar">
            </form>
        </div>
    

</body>
</html>