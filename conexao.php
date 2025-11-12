<?php

class db{

    

    private $host = 'adsumc.mysql.dbaas.com.br';
    private $usuario = 'adsumc';
    private $senha = 'Abacaxi@28';
    private $database = 'adsumc';

    public function conectar(){
        $con = mysqli_connect($this->host, $this->usuario, $this->senha, $this->database);
        return $con;
    }
}