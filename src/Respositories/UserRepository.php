<?php

namespace App\Respositories;

use App\Dtos\UserData;
use PDO;

/**
 * @var User
 * @property int $id
 * @property string $name
 * @property string $paternal_surname
 * @property string $maternal_surname
 * @property string $email
 * @property string $role
 * @property string $avatar_url
 * @property string $created_at
 * @property string $updated_at
 */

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

    public function create(UserData $user): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (
                name, 
                paternal_surname, 
                maternal_surname, 
                email,
                role
            ) 
            VALUES (
                :name,
                :paternal_surname,
                :maternal_surname,
                :email,
                :role
            )"
        );
        $stmt->execute([
            'name' => $user->name,
            'paternal_surname' => $user->paternal_surname,
            'maternal_surname' => $user->maternal_surname,
            'email' => $user->email,
            'role' => $user->role,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }

    public function register(string $email, string $password): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (email, password, role) VALUES (:email, :password, 'admin')"
        );
        $stmt->execute(['email' => $email, 'password' => $password]);
        return $this->pdo->lastInsertId();
    }

    public function verify(int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users SET verified_at = NOW() WHERE id = :userId"
        );
        $stmt->execute(['userId' => $userId]);
        return $stmt->rowCount() > 0;
    }

    
}