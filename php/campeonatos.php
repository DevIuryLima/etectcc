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
}

    //Ler campeonatos do banco
    $camp = new Campeonato();
    $id = $dados_usuario['usuarioId'];
    $campeonatos = $camp->lerCamps($id);

?>


<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title>Campeonatos</title>
    </head>
    <body>

        <nav>

        </nav>
            <div class='campeonatos'>
            <?php

            $allTournaments = $campeonatos;
            foreach($allTournaments as $tournament){echo('<table><tr><th rowspan="3">' .
             $tournament->getTournamentName() . '</th><td>' . $tournament->getGameName() .
              '</td></tr><tr><td>' . date("m-d-Y", strtotime($tournament->getDateHappened())) . 
              '</td></tr><tr><td>'.$tournament->getResults().'</td></tr></table>');} ?>
            </div>
    </body>
</html>
