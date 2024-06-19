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
            }

            if($key == "modalidade"){
                if (is_numeric($valor)){
                    $this->erro = $this->erro .  "O sobrenome não pode ser um número";
                }
            }

            if($key == "nomeCamp"){
                if (is_numeric($valor)){
                    $this->erro = $this->erro .  "O nome não pode ser um número<br>";
                }
            }
            
            if ($this->erro == ""){
                //NENHUM ERRO
                $this->criarCampeonato($dados, $_SESSION['champions_id']);
            }else{
                return $this->erro;
            }
        }
    }

    public function criarCampeonato($dados, $organizador){
        $organizador = $_SESSION['champions_id'];
        $nome = $dados['nomeCamp'];
        $modalidade = $dados['modalidade'];
        $data = $dados['dataCamp'];
        $campId = $this->criarCampId();
        $campUrl = "Campeonato". $campId;
        $descricao = $dados['descricao'];
        $premio = $dados['premio'];
        $participantes = $dados['participantes'];

        $sql = "INSERT INTO usuarios SET nome= :n, torneioId= :ti, data_torneio= :dt, torneioUrl= :tu, descricao= :d, premio= :p, participantes = :pa";
        $sql = $this->pdo-> prepare ($sql);

        $sql->bindValue(":m", $modalidade);
        $sql->bindValue("dt", $data);
        $sql->bindValue(":n",  $nome);
        $sql->bindValue(":ti", $campId);
        $sql->bindValue(":tu", $campUrl);
        $sql->bindValue(":p", $premio);
        $sql->bindValue(":d",  $descricao);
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
}
?>