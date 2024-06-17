<?php
    require("Classes/Classes.php");

    $email = "";
    $senha = "";

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $login = new Login() ;
        $resultado = $login -> validar($_POST);
        
        if($resultado != ""){
            echo "<div>";
            echo "<script>alert('$resultado')</script>";
            echo "</div>";
        }else{
            header( "Location: index.php");
        }
        $email = $_POST['email'];
        $senha = $_POST['senha'];
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHAMPIONS | Login</title>
</head>
<body>

    <header class="cab">
        <a href="#" class="logo">Champions</a>

        <nav class="nav">
  
           
            <button class="btnLogin-popup">Entrar</button>
        </nav>
    </header>

    <section class="secao">
        <div class="painel">
            <span class="fechar"><i class='bx bxs-message-square-x'></i></span>

            <div class="caixaLogin">

                <!--Formulario de login-->
                <div class="formLogin">
                    <div class="loginTxt">
                        <h2>Entrar</h2>
                        <p>Entrar na "#Champions"</p>
                    </div>
                    <form action="" method="post">

                        <div class="input">
                            <span class="icon"><i class='bx bxs-envelope'></i></span>
                            <input value="<?php echo $email ?>" type="email" name="email" required>
                            <label>E-mail</label>   
                        </div>
                        
                        <div class="input">
                            <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                            <input type="password" name="senha" required>
                            <label>Senha</label>   
                        </div>

                        <div class="lembrarEsqueci">
                            <label><input name=''type="checkbox">Lembrar de mim</label>
                            <a href="#">Esqueceu sua senha?</a>
                        </div>

                        <button type="submit" class="btn">Entrar</button>

                        <div class="link">
                            <p>Não tem uma conta? <a href="cadastro.php" class="linkInsc">Criar Conta</a></p>
                        </div>

                    </form>
                </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>