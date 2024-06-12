<im>
<?php

$img = $rowUsuario['imagem'];
?>
    <img id="amigo_img" src="<?php echo $img ?>">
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