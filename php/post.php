<im>
<?php

$imagem = $rowUsuario['imagem'];
?>
    <img id="amigo_img" src="../img/avatarpadrao.png">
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
</div>
<div>
<?php
echo $row['curtidas'];
echo $row['comentarios'];
echo $row['data'];
?>
</div>