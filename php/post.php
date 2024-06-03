<im>
<?php

$imagem = "../img/avatarpadrao.PNG";
if($rowUsuario['genero'] == "Masculino"){$imagem = "../img/user_male.JPG";
}elseif($rowUsuario['genero'] == "Feminino"){$imagem = "../img/user_female.JPG";
}else{$imagem = "../img/avatarpadrao.PNG";
}?>
<img src="<? echo $imagem ?> " referrerpolicy="no-referrer"> </img>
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