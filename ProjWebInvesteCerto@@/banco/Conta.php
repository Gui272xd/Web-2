<?php

class Conta{
    private $nome;
    private $email;
    private $telefone;
    private $senha;

    public function __construct(
        $nome = "NomeEx",
        $email = "email@email.com",
        $telefone = "11111111111",
        $senha = ""
    )
    {
        $this->nome=$nome;
        $this->email=$email;
        $this->telefone=$telefone;
        $this->senha=$senha;
    }


    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;

        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;

        return $this;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;

        return $this;
    }

    public function __toString()
    {
     return "<hr>
     <ul>
        <li> nome={$this->nome} </li>
        <li> email={$this->email} </li>
        <li> telefone={$this->senha} </li>
        <li> senha={$this->senha} </li>
     <ul>";
           
    } 
        
    }


?>