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

//VERIFICA SE O FORMULÁRIO FOI PREENCHIDO
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $equipe = new Equipe() ;
    $resultado = $equipe ->criarEquipe($_POST) ;
    
    if($resultado != ""){
        echo "<Os seguintes erros ocorreram: ". $resultado;
    }else{
        echo "<script>alert('Equipe criada com sucesso!')</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/editar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Equipe</title>
</head>
<body>

    <!-- Barra Lateral -->
    <?php
    include("barraLateral.php");
    ?>

    <section class="secao">
        <div class="container">
            <div id="edit">
                <div class="criarEquipe">
                    <!--Formulario de criação de equipe-->
                    <form action="" method="post" >

                        <div class="input">
                            <label>Nome da equipe:</label>
                            <input value="" type="text" name="nomeEquipe" required>
                        </div>

                        <div class="foto">

                        <button type="submit" class="btn">Criar Equipe</button>

                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>