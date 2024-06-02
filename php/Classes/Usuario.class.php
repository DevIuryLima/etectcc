<?php
require 'config.php';

    class Usuario{
        private $id;
        private $nome;
        private $email;
        private $senha;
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
        

        public function getId(){
            return $this->id;
        }

        public function getNome(){
            return $this->nome;
        }

        public function getEmail(){
            return $this->email;
        }
        public function getSenha(){
            return $this->senha;
        }

        public function setId($id){
            $this->id = $id;
        }

        public function setNome($nome){
            $this->nome = $nome;
        }

        public function setEmail($email){
            $this->email = $email;
        }

        public function setSenha($senha){
            $this->senha = $senha;
        }

        public function inserirUsuario ($nome, $email, $senha){
            $sql = "INSERT INTO usuarios SET nome= :n, email= :e, senha= :s";
            
            $sql = $this->pdo-> prepare ($sql);

            $sql->bindValue(":n", $nome);
            $sql->bindValue(":e", $email);
            $sql->bindValue(":s", $senha);

            $ok = $sql -> execute ();

            return $ok;
        }

        public function checkUsuario($email){
            $sql = "SELECT *FROM usuarios WHERE email = :e";
            $sql = $this->pdo->prepare($sql);
            $sql->bindValue(":e", $email);

            $sql->execute();
            if($sql->rowCount() >0){
                return $sql->fetch();
            }else{
                return array();
            }
        }

        public function usuExiste($email, $sql){
            $stmt = $sql->prepare("SELECT * FROM usuarios WHERE email = :e;");
            $stmt->bindValue(":e", $email);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if($result)
            {
                // Usuário existe.
                return true;
            }
            // Usuário não existe.
            return false;
        }

        public function CheckPassword($senha)
        {
            $sql = "SELECT *FROM usuarios WHERE senha = :s";
            $sql = $this->pdo->prepare($sql);
            $sql->bindValue(":s", $senha);
           $sql->execute();
            if($sql->rowCount() > 0)
            {
                return $sql->fetch();
            }else{
                // Sem resultado.
                return array();
            }
        }

        public function usuExiste2 ($nome, $sql){
            $stmt = $sql->prepare("SELECT * FROM usuarios WHERE nome = :n;");
            $stmt->bindValue(":n", $nome);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if($result)
            {
                // Usuário existe.
                return true;
            }
            // Usuário não existe.
            return false;
        }

    }
    

?>