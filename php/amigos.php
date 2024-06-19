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
    //Ler amigos do banco
    $usuario = new Usuario();
    $id = $dados_usuario['usuarioId'];
    $amigos = $usuario->lerAmigos($id);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/amigos.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Amigos</title>
</head>
<body>

<div class="container">
    <!-- Barra Lateral -->
    <?php
    include("barraLateral.php");
    ?>

    <!-- Área de amigos -->

    <div id="amigos">
        <div>
            <div class="amigo">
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