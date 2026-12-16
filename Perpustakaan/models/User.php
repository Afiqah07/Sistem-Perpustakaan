<?php

class User {
    protected ?int $idUser;
    protected string $nama;
    protected string $email;
    protected string $password;
    protected string $role;

    public function __construct(
        ?int $idUser,
        string $nama,
        string $email,
        string $password,
        string $role
    ) {
        $this->idUser = $idUser;
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    public function tampilkanInfo(): string {
        return "ID User: " . $this->idUser .
            "<br>Nama: " . $this->nama .
            "<br>Email: " . $this->email .
            "<br>Role: " . $this->role;
    }

    public function getIdUser(): ?int {
        return $this->idUser;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getRole(): string {
        return $this->role;
    }
}