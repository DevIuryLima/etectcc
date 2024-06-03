<?php

class Login{
    private $erro = "";
    private $pdo;
    public function __construct(){
        $dns = "mysql:dbname=bancotcc;host=localhost";
        $dbUser = "root";
        $dbPass = "";

        try {
            $this->pdo = new PDO($dns, $dbUser, $dbPass);
            //echo"<h2>Conectado ao banco";
        } catch (Exception $e){
            echo "<h3> INDISPONÍVEL. Tente mais tarde</h3><br>";
        }
    }
    public function validar($dados){
        $email = $dados['email'];
        $senha = $dados['senha'];
        $sql = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :e");
        $sql->bindValue(":e", $email);
        $sql->execute();
        $resultado = $sql->fetch();
        if($resultado){
            if($resultado['senha'] == $senha){
                //Criar Dados da Sessão
                $_SESSION['champions_id'] = $resultado['usuarioId'];
            }else{
                return $this->erro .="Senha incorreta";
            }
        }else{
            return $this->erro .= "Usuário incorreto";
        }
    }

    public function check_login($id){
        //Checar Login
        if(is_numeric($id)){

        $sql = $this->pdo-> prepare("SELECT * FROM usuarios WHERE usuarioId = :ui limit 1 ");
        $sql->bindValue(":ui", $id);
        $sql->execute();
        $resultado = $sql->fetchAll();
        if($resultado){
            $dadosUsuario = $resultado[0];
            return $dadosUsuario;
            }else{
            header("Location:login.php");
            die();
            }
        }else{
            return false;
        }
    }
    
    
}
