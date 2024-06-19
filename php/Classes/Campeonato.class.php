<?php

class Campeonato{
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
            }elseif ($this->erro == ""){
                //NENHUM ERRO
                $this->criarCampeonato($dados);
                return;
            }else{
                return $this->erro;
            }
        }
    }

    public function criarCampeonato($dados){
        $organizador = $_SESSION['champions_id'];
        $nome = $dados['nomeCamp'];
        $modalidade = $dados['modalidade'];
        $data = $dados['dataCamp'];
        $torneioId = $this->criarCampId();
        $torneioUrl = "Campeonato". $torneioId;
        $descricao = $dados['descricao'];
        $premio = $dados['premio'];
        $participantes = $dados['participantes'];

        $sql = "INSERT INTO torneios SET nome= :n, torneioId= :ti, data_torneio= :dt, torneioUrl= :tu, organizador= :o, descricao= :d, modalidade=:m, premio= :p, participantes = :pa";
        $sql = $this->pdo-> prepare ($sql);

        $sql->bindValue(":n",  $nome);
        $sql->bindValue(":ti", $torneioId);
        $sql->bindValue("dt", $data);
        $sql->bindValue(":tu", $torneioUrl);
        $sql->bindValue(":o", $organizador);
        $sql->bindValue(":d",  $descricao);
        $sql->bindValue(":m", $modalidade);
        $sql->bindValue(":p", $premio);
        $sql->bindValue(":pa", $participantes);

        $ok = $sql -> execute ();
        return $ok;
    }
    private function criarCampId(){
        $aleatorio = rand(4,9);
        $numero = "";
        for ($i=0; $i < $aleatorio ; $i++) { 
            # Código...
            $novo_aleatorio = rand(0,9);

            $numero = $numero . $novo_aleatorio;
        }
        return $numero;
    }

    public function lerCamps($id){
        $sql = $this->pdo->prepare("SELECT * FROM torneios WHERE torneioId = '$id' ORDER BY id DESC limit 20");
        $sql->execute();
        $result = $sql->fetchAll();
        if($result){
            return $result;
        }else{
            return false;
        }

    }
}
