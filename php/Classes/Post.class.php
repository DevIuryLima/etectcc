<?php

class Post{
    private $erro = "";

    private $pdo;

    public function criarPost($usuarioId, $dados){
        if(!empty($dados['post'])){
            $post = addslashes($dados['post']);
            $postId = $this->criarPostId();
            $sql = $this->pdo->prepare("INSERT INTO posts SET postId = :pi, usuarioId = :ui, post = :p");
            $sql->bindValue(":pi", $postId);
            $sql->bindValue(":ui", $usuarioId);
            $sql->bindValue(":p", $post);
            $sql->execute();
            
        }else{
            return $this->erro .= "O post não pode estar vazio";
        }
        return $this->erro;
    }
    public function lerPost($id){
        $sql = $this->pdo->prepare("SELECT * FROM posts WHERE usuarioId = '$id' ORDER BY id DESC limit 10");
        $sql->execute();
        $result = $sql->fetchAll();
        if($result){
            return $result;
        }else{
            return false;
        }

    }

    private function criarPostId(){
        $aleatorio = rand(4,9);
        $numero = "";
        for ($i=0; $i < $aleatorio ; $i++) { 
            # Código...
            $novo_aleatorio = rand(0,9);

            $numero = $numero . $novo_aleatorio;
        }
        return $numero;
    }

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

}