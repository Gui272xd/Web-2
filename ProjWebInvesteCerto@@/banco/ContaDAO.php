<?php

require_once "Conexao.php";

class ContaDAO{
    private $con;

    private function getCon()
    {
        $bd = new Conexao();
        $this->con = $bd->getMysqli();
        return $this->con;
    }

    public function salvar(Conta $conta)
    {
        $sql = "INSERT INTO contas(
            nome,
            email,
            telefone,
            senha,

            VALUES(
            '{$conta->getNome()}',
            '{$conta->getEmail()}',
            '{$conta->getTelefone()}',
            '{$conta->getSenha()}',
        )";

        $status = $this->getCon()->query($sql);
        $this->getCon()->close();

        return $status;

    }
}

?>