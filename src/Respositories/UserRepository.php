<?php

namespace App\Respositories;

use PDO;

class UserRepository {
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query("SELECT 
            id, 
            name, 
            paternal_surname,
            maternal_surname,
            email,
            role,
            avatar_url
        FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_OBJ);
    }

    public function find(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }
}