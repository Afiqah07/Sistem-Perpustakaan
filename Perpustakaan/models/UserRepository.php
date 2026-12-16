<?php

class UserRepository {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function tambahUser(
        string $nama,
        string $email,
        string $password
    ): bool {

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

    public function cariBerdasarkanEmail(string $email): array|false {

        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cariBerdasarkanId(int $id): array|false {

        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
