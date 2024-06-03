        <div class="card">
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
                <img class="foto" src= <?php echo $imagem ?> alt="foto"></img>
                </a>
            </div>

            <div class="nome"> <?php echo "<h2> $dados_usuario[3] ". $dados_usuario[4] ." </h2>" ?> </div>

        <nav class = "menu-lateral">
            <div class="btn-expandir">
                <i class="bi bi-list"></i>
            </div>

            <ul>
              <div class="img">
                  <a href="editarPerfil.php"> <img class = "foto" src = <?php echo $imagem ?> alt = "foto"> </a>
              </div>

              <div class="nome">
                  <?php echo "<h2> " . $dados_usuario[3] ." ". $dados_usuario[4] ."</h2>"; ?>
              </div>

                <li class="item-menu">
                    <a href="index.php">
                        <span class = "icon">
                            <i class="bi bi-house"></i>
                        </span>
                            
                        <span class = "txt-link"> Inicio </span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="amigos.php">
                        <span class = "icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span class = "txt-link"> Amigos </span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="equipes.php">
                        <span class = "icon">
                            <i class="bi bi-heart"></i>
                        </span>

                        <span class = "txt-link"> Equipes</span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="campeonatos.php">
                        <span class = "icon">
                            <i class="bi bi-trophy"></i>
                        </span>

                        <span class = "txt-link"> Campeonatos</span>
                    </a>
                </li>

                <li class="item-menu">
                    <a href="historico.php">
                        <span class = "icon">
                            <i class="bi bi-list-check"></i>    
                        </span>

                        <span class = "txt-link"> Historico </span>
                    </a>
                </li>
            </ul>
    </nav> 
    </div>