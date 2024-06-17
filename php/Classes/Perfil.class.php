<?php

class Perfil{
    function lerPerfil($id){
        $id= addslashes($id);
        $connect = new Conexao();
        $query = "SELECT * FROM usuarios WHERE usuarioId = '$id' limit 1";
        $dados = $connect->lerDb($query);
        return $dados;
    }
}