<?php

class Conexao{
    private $server = "localserver";
    private $user = "root";
    private $password = "";
    private $database = "investecerto";
    private $mysqli;
    public function __construct()
    {
        $this-> mysqli = new mysqli(

            $this->server,
            $this->user,
            $this->password,
            $this->database
        );
    }

    public function getMysqli(){
        return $this->mysqli;
    }
}

?>
