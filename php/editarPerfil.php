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

    //Checa se algo já foi enviado
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if(isset($_FILES['file']['name']) && $_FILES['file']['name'] !=""){
            //Tudo está correto            
            $diretorio = "uploads/". $dados_usuario['usuarioId'] . "/";
            
            //Criar diretório de fotos
            if(!file_exists($diretorio)){
                mkdir($diretorio, 0777, true);
                file_put_contents($diretorio. "index.php", "");
            }
            $imagem = new Imagem();
            
            $filename = $diretorio . $imagem->gerarArquivo(20);

            move_uploaded_file($_FILES['file']['tmp_name'], $filename );

            if(file_exists($filename)){

            if($_FILES['file']['type'] == "image/jpeg" || 
            $_FILES['file']['type'] == "image/jpg" ||
            $_FILES['file']['type'] == "image/png" ||
            $_FILES['file']['type'] == "image/gif") {
                $tamanhoPermitido = (1024 * 1024) * 3;
                if($_FILES['file']['size'] <= $tamanhoPermitido){

                    $nome= $_POST['nome'];
                    $sobrenome= $_POST['sobrenome'];
                    $interesse= $_POST['interesse'];
                    $biografia= addslashes($_POST['biografia']);
                    $usuarioId = $dados_usuario['usuarioId'];
                    $query = "UPDATE usuarios SET imagem = '$filename', nome= '$nome', sobrenome='$sobrenome', interesse='$interesse', biografia='$biografia' WHERE usuarioId = '$usuarioId' limit 1";
                    $conexao = new Conexao();
                    $conexao->salvarDb($query);
                        
                    header("Location: index.php");
                }else{
                    echo "<div>";
                    echo "<script>alert('Imagem muito grande, máximo de 3MB')</script>";
                    echo "</div>";
                }
            }
        }
        }else{
            echo "<div>";
            echo "<script>alert('Formato de imagem inválido')</script>";
            echo "</div>";}
    }
    
        

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/editar.css">
    <link rel="stylesheet" href="../css/lateral.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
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
        <!-- Formulário de edit -->
        <div id="edit">
            <form method="post" enctype="multipart/form-data">
                <div class="foto"> <input type= "file" name="file" id="foto">
                <label for="foto">Editar foto de Perfil</label>
               
                </div>

            <div class="input">
                <input type="name" name="nome" id="nome" value="<?php echo $dados_usuario['nome'] ?>" required>
                <label for="nome">Nome</label>   
            </div>

            <div class="input">
                <input type="name" name="sobrenome" id="sobrenome " value="<?php echo $dados_usuario['sobrenome'] ?>" required>
                <label for="sobrenome">Sobrenome</label>   
            </div>

            <div class="input">
                <input type="text" name="interesse" id="interesse" value="<?php echo $dados_usuario['interesse'] ?>" required>
                <label for="interesse">Jogos/Esportes</label>   
            </div>

            <div class="input">
            <div class="input">
                <input type="text" name="biografia" id="bio" value="<?php echo $dados_usuario['biografia'] ?>" required>
                <label for="bio">Sobre Mim</label>   
            </div>
            </div>

            <button type="submit" class="btnatt">Atualizar Informações</button>

            </form>
        </div>


</body>
</html>