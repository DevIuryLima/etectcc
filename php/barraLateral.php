<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="../css/lateral.css">

<header class="cab">

<form action="resultadoPesquisa.php">
    <input type="text" name="pesquisa" placeholder="Digite sua pesquisa">
    <button type="submit">Pesquisar</button>
</form> 

<nav class="nav">
    <a href="criarEquipe.php">Criar Equipe</a>
    <a href="criarCampeonato.php">Criar Campeonato</a>
</nav>

<nav class="nav2">
    <a href="deslogar.php"><button> Sair  </button></a>
</nav>

</header>


<div class="menu-lateral">
    <div class="img">
        <?php
        $imagem ="";
        if($dados_usuario['genero'] == "Masculino"){
            $imagem = "../img/user_male.jpg";
        }elseif($dados_usuario['genero'] == "Feminino"){
            $imagem = "../img/user_female.jpg";
        }else {
            $imagem = "../img/avatarpadrao.png";
        }
        if(file_exists($dados_usuario['imagem'])){
            $imagem = $dados_usuario['imagem'];
        }
        ?>

    <a href = "editarPerfil.php">
        <img class="foto" id="foto" src= <?php echo $imagem ?> alt="foto"></img>
    </a>
    </div>
    
    <nav class="menu">
  <div class="nome">
    <h2><?php echo $dados_usuario[3] . " " . $dados_usuario[4]; ?></h2>
  </div>

  <a href="index.php" class="item-menu">
    <i class='bx bxs-home-alt-2'></i>
    <span class="txt-link">Inicio</span>
  </a>

  <a href="amigos.php" class="item-menu">
    <i class='bx bxs-group'></i>
    <span class="txt-link">Amigos</span>
  </a>

  <a href="equipes.php" class="item-menu">
    <i class='bx bxs-t-shirt'></i>
    <span class="txt-link">Equipes</span>
  </a>

  <a href="campeonatos.php" class="item-menu">
    <i class='bx bxs-trophy'></i>
    <span class="txt-link">Campeonatos</span>
  </a>

  <a href="historico.php" class="item-menu">
    <i class='bx bx-history'></i>
    <span class="txt-link">Historico</span>
  </a>
</nav>

    </nav> 
</div>