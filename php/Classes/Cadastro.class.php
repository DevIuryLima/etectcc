<?php

class Cadastro{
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
        foreach ($dados as $key => $valor) {
            # codigo...
            if(empty($valor)){
                $this->erro .= $key . "não preenchido!<br>" ;
            }
            if($key == "email"){
                if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/", $valor)){
                    $this->erro = $this->erro .  "Email inválido.<br>";
                }
            }
            if($key == "nome"){
                if (is_numeric($valor)){
                    $this->erro = $this->erro .  "O nome não pode ser um número<br>";
                }
                if (strstr($valor," ")){
                    $this->erro = $this->erro . "O nome não pode ter espaço";
                }
            }
            if($key == "sobrenome"){
                if (is_numeric($valor)){
                    $this->erro = $this->erro .  "O sobrenome não pode ser um número";
                }
                
            }
        }

        if ($this->erro == ""){
            //NENHUM ERRO
            $this->criarUsuario($dados);
        }else{
            return $this->erro;
        }
    }

    public function criarUsuario($dados){
        $nome = $dados['nome'];
        $sobrenome = $dados['sobrenome'];
        $genero = $dados['genero'];
        $email = $dados['email'];
        $senha = $dados['senha'];
        $usuarioId = $this->criarUsuarioId();
        $usuarioUrl = "user". $usuarioId;
        if($genero == "Masculino"){$imagem = "../img/user_male.jpg";
        }elseif($genero == "Feminino"){$imagem = "../img/user_female.jpg";
        }else{$imagem = "../img/img/avatarpadrao.png";
        }
        $biografia = ""; 

        $sql = "INSERT INTO usuarios SET nome= :n, sobrenome= :sn, genero= :g, email= :e, senha= :s, usuarioId= :ui, usuarioUrl= :uu, imagem= :i, biografia = :b";
        $sql = $this->pdo-> prepare ($sql);

            $sql->bindValue(":n",  $nome);
            $sql->bindValue(":sn", $sobrenome);
            $sql->bindValue(":g",  $genero);
            $sql->bindValue(":e",  $email);
            $sql->bindValue(":s",  $senha);
            $sql->bindValue(":ui", $usuarioId);
            $sql->bindValue(":uu", $usuarioUrl);
            $sql->bindValue(":i",  $imagem);
            $sql->bindValue(":b",  $biografia);
            $ok = $sql -> execute ();

            return $ok;
    }
    private function criarUsuarioId(){
        $aleatorio = rand(4,9);
        $numero = "";
        for ($i=0; $i < $aleatorio ; $i++) { 
            # Código...
            $novo_aleatorio = rand(0,9);

            $numero = $numero . $novo_aleatorio;
        }
        return $numero;
    }
}
?>