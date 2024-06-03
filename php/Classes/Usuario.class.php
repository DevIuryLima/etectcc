<?php
    class Usuario{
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

        public function lerDados($id){
            $sql = $this->pdo->prepare("SELECT * FROM usuarios WHERE usuarioId = '$id' limit 1");
            $sql->execute();
            $result = $sql->fetchAll();
            if($result){
                $row = $result[0];
                return $row;
            }else{
                return false;
            }
        }

        public function lerUsuario($id){
            $sql = $this->pdo->prepare("SELECT * FROM usuarios WHERE usuarioId = '$id' limit 1");
            $sql->execute();
            $result = $sql->fetchAll();
            if($result){
                return $result[0];
            }else{
                return false;
            }
            
        }

        public function lerAmigos($id){
            $sql = $this->pdo->prepare("SELECT * FROM usuarios WHERE usuarioId != '$id'");
            $sql->execute();
            $result = $sql->fetchAll();
            if($result){
                return $result;
            }else{
                return false;
            }
            
        }
    }    
