<?php
    require("Classes/Classes.php");
    
    $nome = "";
    $sobrenome = "";
    $email = "";

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $cadastro = new Cadastro() ;
        $resultado = $cadastro -> validar($_POST);
        
        if($resultado != ""){
            echo "<script>alert('$resultado')<script>";
        }else{
            header( "Location: login.php");
        }
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $email = $_POST['email'];
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/cadastro.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHAMPIONS | Cadastro</title>
</head>
<body>

    <section class="secao">
        <div class="painel">
            <div class="caixaLogin">

                <!--Formulario de inscrição-->
                <div class="formInsc">
                    <div class="loginTxt">
                        <h2>Inscreva-se</h2>
                        <p>Torne-se um Champion agora mesmo!</p>
                    </div>
                    <form action="" method="post">

                        <div class="input">
                            <span class="icon"><i class='bx bxs-user'></i></span>
                            <input value="<?php echo $nome ?>" type="text" name="nome" id="nome" required>
                            <label for="nome">Nome</label>   
                        </div>
                        <div class="input">
                            <span class="icon"><i class='bx bxs-user'></i></span>
                            <input value="<?php echo $sobrenome ?>" type="text" name="sobrenome" id="sobrenome" required>
                            <label for="sobrenome">Sobrenome</label>   
                        </div>
                        <div class="chkbox">
                            <label for="genero">Gênero:</label>
                            <select name="genero" id="genero">
                                <option value="0">Escolha um gênero</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Feminino">Feminino</option>
                                <option value="Não escolheu">Prefiro não escolher</option>
                            </select>
                        </div>                                                                                
                        <div class="input">
                            <span class="icon"><i class='bx bxs-envelope'></i></span>
                            <input value="<?php echo $email ?>" type="email" name="email" id="email" required>
                            <label for="email">E-mail</label>   
                        </div>
                        
                        <div class="input">
                            <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                            <input type="password" name="senha" id="senha" required>
                            <label for="senha">Senha</label>   
                        </div>
                        <div class="input">
                            <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                            <input type="password" name="senha2" id="senha2" required>
                            <label for="senha2">Confirme a Senha</label>   
                        </div>

                        <div class="lembrarEsqueci">
                            <label><input type="checkbox" name='termoDeUso'>Ao se inscrever, você concorda com os Termos de Serviço e a Política de Privacidade, incluindo o Uso de Cookies.</label>
                        </div>

                        <button type="submit" class="btn">Criar Conta</button>

                        <div class="link">
                            <p>Já tem uma conta? <a href="login.php" class="linkLogin">Iniciar Sessão</a></p>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>