<?php

class UserRepository {

    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function tambahUser($nama, $email, $password) {

        $sql = "INSERT INTO users (nama, email, password, role)
                VALUES (:nama, :email, :password, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':password' => $password,
            ':role' => 'anggota'
        ]);
    }

    public function cariBerdasarkanEmail($email) {

        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cariBerdasarkanId($id) {

        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
