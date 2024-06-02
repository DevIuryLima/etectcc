<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../js/acesso.js"></script>
    <link rel="stylesheet" href="../css/estiloPrincipal.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>CHAMPIONS | Cadastro</title>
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

                <!--Formulario de inscrição-->
                <div class="formInsc">
                    <div class="loginTxt">
                        <h2>Inscreva-se</h2>
                        <p>Torne-se um Champion agora mesmo!</p>
                    </div>
                    <form action="" method="post">

                        <div class="input">
                            <span class="icon"><i class='bx bxs-user'></i></span>
                            <input type="text" name="nome" required>
                            <label>Nome</label>   
                        </div>
                        <div class="input">
                            <span class="icon"><i class='bx bxs-user'></i></span>
                            <input type="text" name="sobrenome" required>
                            <label>Sobrenome</label>   
                        </div>
                        <div class="input">
                            <label>Gênero:</label>
                            <select name="genero" id="genero">
                                <option value="0">Escolha um gênero</option>
                                <option value="1">Masculino</option>
                                <option value="2">Feminino</option>
                                <option value="3">Prefiro não escolher</option>
                            </select>
                        </div>                                                                                
                        <div class="input">
                            <span class="icon"><i class='bx bxs-envelope'></i></span>
                            <input type="email" name="email" required>
                            <label>E-mail</label>   
                        </div>
                        
                        <div class="input">
                            <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                            <input type="password" name="senha" required>
                            <label>Senha</label>   
                        </div>
                        <div class="input">
                            <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                            <input type="password" name="senha" required>
                            <label>Confirme a Senha</label>   
                        </div>

                        <div class="lembrarEsqueci">
                            <label><input type="checkbox" name='termoDeUso'>Ao se inscrever, você concorda com os Termos de Serviço e a Política de Privacidade, incluindo o Uso de Cookies.</label>
                            <a href="#">Esqueceu sua senha?</a>
                        </div>

                        <button type="submit" name='btnCriar' class="btn">Criar Conta</button>

                        <div class="link">
                            <p>Já tem uma conta? <a href="#" class="linkLogin">Iniciar Sessão</a></p>
                        </div>

                    </form>
                </div>
            </div>

            <div class="faceGoogle">
                <a href="#"><i class='bx bxl-google'></i></i><span>Login com Google</span></a>
                <a href="#"><i class='bx bxl-facebook-circle' ></i><span>Login com Facebook</span></a>
            </div>

        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>