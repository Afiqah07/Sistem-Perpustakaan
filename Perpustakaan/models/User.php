<?php

class User {
    protected $idUser;
    protected $nama;
    protected $email;
    protected $password;
    protected $role;

    public function __construct($idUser, $nama, $email, $password, $role) {
        $this->idUser = $idUser;
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    public function tampilkaninfo() {
        return "ID User: " . $this->idUser .
                "<br>Nama: " . $this->nama .
                "<br>Email: " . $this->email .
                "<br>Role: " . $this->role;
    }

    public function getNama() {
        return $this->nama;
    }
    
    public function getEmail() {
        return $this->email;
    }

    public function getRole() {
        return $this->role;
    }
}