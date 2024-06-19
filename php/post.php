<?php
//BUSCA A IMAGEM DOS AUTORES DOS POSTS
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
    <!-- DEFINE A IMAGEM DOS AUTORES DOS POSTS -->
<a href="perfil.php?id=<?php echo $rowUsuario['usuarioId'];?>" style="text-decoration: none; color: white;">
    <div class="imgAutorPost">
        <img id="amigo_img" src="<?php echo $img ?>" style="width: 150px; height: 150px; border-radius: 50px; margin-top: 20px;">
    </div>

    <div>
        <?php
            echo htmlspecialchars($rowUsuario['nome']). " " . htmlspecialchars($rowUsuario['sobrenome']) . "<br>";
        ?>
    </div>
</a>
<div class="post">
    <?php
        echo "<br>". htmlspecialchars($row['post']) . "<br>";
    ?>
<br>
    <?php
        if (file_exists($row['Img'])){
            $postImg = $row['Img'];
            echo "<img src= '$postImg' style='max-width:80%;max-height:80%'>";
        }

    ?>

</div>

<div>
    <?php
    //    echo $row['curtidas'];0
    //    echo $row['comentarios'];

    ?>
    <a href="">Curtir</a> 
    <a href="">Comentar</a> 
    <?php 
    $posts = new Post ;
    if($posts->autorPost($row['postId'], $_SESSION['champions_id'])){
        echo "<a href='editPost.php'>Editar</a> <a href='deletarPost.php?id=$row[postId]'>Deletar</a>";
        } ?>
    <?php echo $row['data']; ?>

</div>