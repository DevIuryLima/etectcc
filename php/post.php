<?php
    $img ="";
    if(file_exists($dados_usuario['imagem'])){
        $img = $dados_usuario['imagem'];
    }else{
        if($dados_usuario['genero'] == "Masculino"){
            $img = "../img/user_male.jpg";
        }elseif($dados_usuario['genero'] == "Feminino"){
            $img = "../img/user_female.jpg";
        }else {
            $img = "../img/avatarpadrao.png";
        }
    }
?>

<div>
    <a href="perfil.php?id=<?php echo $rowUsuario['usuarioId'];?>"><img id="amigo_img" src="<?php echo $img ?>"></a>
</div>

<div>
    <?php
        echo $rowUsuario['nome']. " " . $rowUsuario['sobrenome'] . "<br>";
    ?>
</div>

<div>
    <?php
        echo $row['post'] . "<br>";
    ?>
<br>
    <?php
        if (file_exists($row['Img'])){
            $postImg = $row['Img'];
            echo "<img src= '$postImg'>";
        }
    ?>
</div>

<div>
    <?php
        echo $row['curtidas'];
        echo $row['comentarios'];
        echo $row['data'];
    ?>
</div>