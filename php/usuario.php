<?php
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
<div id="amigos">
    <a href="perfil.php?id=<?php echo $rowAmigo['usuarioId'];?>" style="text-decoration:none;"><img id="amigo_img" src="<?php echo $amigoImg ?>" style="color:width: 150px; height: 150px; border-radius: 50px; margin-top: 20px;">
    <br>
    <?php
    echo $rowAmigo['nome']. " " . $rowAmigo['sobrenome'] . "<br>";
    ?>
    </a>
</div>
<?php
