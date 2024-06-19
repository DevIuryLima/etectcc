<?php

class Equipe{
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
            if($key == "nome"){
                if (is_numeric($valor)){
                    $this->erro = $this->erro .  "O nome não pode ser um número<br>";
                }
            }

            
            if ($this->erro == ""){
                //NENHUM ERRO
                $this->criarEquipe($dados);
            }else{
                return $this->erro;
            }
        }
    }

    public function criarEquipe($dados){
        $nome = $dados['nomeEquipe'];
        $equipeId = $this->criarEquipeId();
        $imagem = "";
        $criador = $_SESSION['champions_id'];
        $membros = 1;
        $equipeUrl = "equipe." . $equipeId;

        $sql = "INSERT INTO equipes SET nome= :n, equipeId= :ui, equipeUrl= :eu, criador = :c, equipeImg = :i, membros= :m";
        $sql = $this->pdo-> prepare ($sql);

            $sql->bindValue(":n",  $nome);
            $sql->bindValue(":ui", $equipeId);
            $sql->bindValue("eu", $equipeUrl);
            $sql->bindValue(":i",  $imagem);
            $sql->bindValue(":c", $criador);
            $sql->bindValue(":m", $membros);
            $ok = $sql -> execute ();

            return $ok;
    }
    private function criarEquipeId(){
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