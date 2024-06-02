<?php
class Equipe{
    
    private $id;
    private $nome;
    private $coach;
    private $membro;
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
    public function setId($id){
        $this->id = $id;
    }
    public function getNome(){
        return $this->nome;
    }
    public function setNome($nome){
        $this->nome = $nome;
    }
    public function getCoach(){
        return $this->coach;
    }
    public function setCoach($coach){
        $this->coach = $coach;
    }
    public function getMembro(){
        return $this->coach;
    }
    public function setMembro($membro){
        $this->membro = $membro;
    }

    public function addEquipe ($nome, $coach , $membro){
        $sql = "INSERT INTO equipe SET nome= :n, coach= :c, membro = :m";
        
        $sql = $this -> pdo -> prepare ($sql);

        $sql->bindValue(":n",$nome);
        $sql->bindValue(":c",$coach);
        $sql->bindValue(":m",$membro);

        $ok = $sql -> execute ();
        return $ok;
    }
    

}