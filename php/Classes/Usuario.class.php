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

        public function editarPerfil($dados, $imagem){
            $updateArquivos = "UPDATE usuarios SET nome = :n, sobrenome=:sn, imagem = :img, interesse= :i, biografia = :b WHERE usuarioId = :ui";
                $id = $dados['usuarioId'];
                $nome = $dados['nome'];
                $sobrenome = $dados['sobrenome'];
                $imagem = $dados['imagem'];
                $interesse = $dados['interesse'];
                $biografia = $dados['biografia'];
                $sql = $this->pdo->prepare($updateArquivos);
                $sql->bindValue(':ui', $id);
                $sql->bindValue(':n', $nome);
                $sql->bindValue(':sn', $sobrenome);
                $sql->bindValue(':img', $imagem);
                $sql->bindValue(':i', $interesse);
                $sql->bindValue(':b', $biografia);
                $sql->execute();
                $contar = $sql->rowCount();

                if($contar>0){
                    echo "<script> alert('Os dados foram atualizados!!') </script>";
                        
                }else{
                    echo "<script> alert('Não foi possível alterar os dados!!') </script>";
                }
        }

    }    
