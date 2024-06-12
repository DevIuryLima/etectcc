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
    <a href="profile.php?id=<?php echo $rowAmigo['usuarioId'];?>"><img id="amigo_img" src="<?php echo $amigoImg ?>">
    <br>
    <?php
    echo $rowAmigo['nome']. " " . $rowAmigo['sobrenome'] . "<br>";
    ?>
    </a>
</div>
<?php
