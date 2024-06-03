<?php

class Conexao{
    private $host = "localhost";
    private $dbUser = "root";
    private $dbPass = "";

    private $dbName = "bancotcc";

    public function conectarDb(){
        $conexao = mysqli_connect($this->host, $this->dbUser, $this->dbPass, $this->dbName);
        return $conexao;
    }
    public function lerDb($query){
        $conn = $this->conectarDb();
        $result = mysqli_query($conn, $query);
        if (!$result){
            return false;
        }else{
            $dados = false;
            while ($row = mysqli_fetch_array($result)){
                $dados[] = $row;
            }
            return $dados;
        }
    }
    public function salvarDb($query){
        $conn = $this->conectarDb();
        $result = mysqli_query($conn, $query);
        if (!$result){
            return false;
        }else{
            return true;
        }
    }
}

$conn = new Conexao();