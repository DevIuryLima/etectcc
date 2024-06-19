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

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    $torneio = new Campeonato();
    $resultado = $torneio -> validar($_POST);
    
    if($resultado != ""){
        echo "<script>alert('$resultado')<script>";
    }else{
        echo "<script>alert('Torneio criado com sucesso!')</script>";
    }
}
?>
<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="../css/editar.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <title>Criar Campeonato</title>
    </head>
    <body>
        <!-- Barra Lateral -->
        <?php
        include("barraLateral.php");
        ?>

        <!-- Formulário criação de camponato -->

        <div id='edit'>
            <header>
                <h1>CRIAR CAMPEONATO</h1>
            </header>
            <form action="" method="post">

                <label for="modalidade">Modalidade:</label>
                <input type="text" name="modalidade" id="modalidade"><br>

                <label for="dataCamp">Data do Campeonato:</label>
                <input type="datetime-local" name="dataCamp" value="<?php if(isset($campData)){echo($campData);}?>"><br>
                
                <label for="nomeCamp">Nome do Campeonato:</label>
                <input type="text" name="nomeCamp" value="<?php if(isset($campNome)){echo($campNome);}?>"><br>

                <label for="premio">Premio:</label>
                <input type="text" name="premio" id="premio"><br>

                <label for="descricao">Descrição do Campeonato:</label>
                <textarea name="descricao" id="descricao"></textarea>

                <label for="participantes">Número de Equipes:</label>
                    <select name="participantes">
                        <option value="4" selected>4</option> 
                        <option value="8">8</option>
                        <option value="16">16</option>
                        <option value="32">32</option>
                        <option value="64">64</option>
                    </select> <br>

                <input type="submit" value="Criar Campeonato">
            
            </form> 
        </div>
    </body>
</html>
