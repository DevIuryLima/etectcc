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
        $result = $sql->fetch();
        if($result){
            $row = $result[0];
            if($senha == $row['senha']){
                //Criar Sessão               
                $_SESSION['Champions_id'] = $row['id'];
            }else{
                $this->erro .= "Senha incorreta";
            }
        }else{
            return $this->erro .= "Usuário incorreto";
        }
    }
}
?>