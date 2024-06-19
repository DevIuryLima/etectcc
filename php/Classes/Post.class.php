<?php
class Post{
    private $erro = "";

    private $pdo;

    public function criarPost($usuarioId, $dados, $arquivos){
        if(!empty($dados['post']) || !empty($arquivos['file']['name'])){
        
            $temImg = 0;
            $postImg = "";
            if(!empty($arquivos['file']['name'])){
                $diretorio = "uploads/". $usuarioId . "/";
            
                //Criar diretório de imagem de posts
                if(!file_exists($diretorio)){
                    mkdir($diretorio, 0777, true);
                    file_put_contents($diretorio. "index.php", "");
                }
                $imagemClasse = new Imagem();
                
                $postImg = $diretorio . $imagemClasse->gerarArquivo(20) . ".jpg";

                move_uploaded_file($_FILES['file']['tmp_name'], $postImg );

                $temImg = 1;
            }

            $post = addslashes($dados['post']);
            $postId = $this->criarPostId();
            $sql = $this->pdo->prepare("INSERT INTO posts SET postId = :pi, usuarioId = :ui, post = :p, temImg = :ti, Img = :img");
            $sql->bindValue(":pi", $postId);
            $sql->bindValue(":ui", $usuarioId);
            $sql->bindValue(":p", $post);
            $sql->bindValue(":ti", $temImg);
            $sql->bindValue(":img", $postImg);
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

    public function lerPostEspecifico($postId){

        if(!is_numeric($postId)){
            return false;
        }
        
        $sql = $this->pdo->prepare("SELECT * FROM posts WHERE postId = '$postId' limit 1");
        $sql->execute();
        $result = $sql->fetchAll();
        if($result){
            return $result[0];
        }else{
            return false;
        }

    }    
    public function deletarPost($postId){

        if(!is_numeric($postId)){
            return false;
        }
        
        $sql = $this->pdo->prepare("DELETE FROM posts WHERE postId = :pi limit 1");
        $sql->bindValue(":pi", $postId);
        $sql->execute();
    }    
    
    public function autorPost($postId, $autorId){

        if(!is_numeric($postId)){
            return false;
        }
        
        $sql = $this->pdo->prepare("SELECT * FROM posts WHERE postId = :pi limit 1");
        $sql->bindValue(":pi", $postId);
        $sql->execute();
        $resultado = $sql->fetchAll();
        if(is_array($resultado)){
            if($resultado[0]['usuarioId'] == $autorId){
                return true;
            }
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