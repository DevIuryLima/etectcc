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

    //SE ALGO FOI PESQUISADO
    if(isset($_GET['pesquisa'])){
        $pesquisa = addslashes($_GET['pesquisa']);
        $sql = "SELECT * FROM usuarios WHERE nome LIKE '%$pesquisa%' || sobrenome LIKE '%$pesquisa%' limit 15";
        $conexao = new Conexao();
        $result = $conexao->lerDb($sql);
    }else{
        $erro = "Nenhum resultado encontrado!";
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Pesquisa</title>
</head>
<body>

<div class="container">
    <!-- Barra Lateral -->
    <?php
    include("barraLateral.php");
    ?>
    
    <!-- Área resultado da pesquisa -->
    <h2>EM MANUTENÇÃO</h2>
</body>
</html>