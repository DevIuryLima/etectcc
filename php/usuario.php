<link rel="stylesheet" href="../css/usuario.css">
<?php
//Define a imagem de perfil dos usuários
    $amigoImg ="";
    if(file_exists($rowAmigo['imagem'])){
        $amigoImg = $rowAmigo['imagem'];
    }else{
        if($rowAmigo['genero'] == "Masculino"){
            $amigoImg = "../img/user_male.jpg";
        }elseif($rowAmigo['genero'] == "Feminino"){
            $amigoImg = "../img/user_female.jpg";
        }else {
            $amigoImg = "../img/avatarpadrao.png";
        }
    }
?>
<!-- Busca a imagem de perfil dos amigos -->
<div class="boxamg">
    <a href="perfil.php?id=<?php echo $rowAmigo['usuarioId'];?>" style="text-decoration:none;"><img id="amigo_img" src="<?php echo $amigoImg ?>" style="color:width: 150px; height: 150px; border-radius: 10%; margin-top: 20px;">
    <br>
        <?php
            echo $rowAmigo['nome']. " " . $rowAmigo['sobrenome'] . "<br>";
        ?>
    </a>
</div>
<?php
