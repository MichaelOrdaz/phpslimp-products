<?php

namespace App\Respositories;

use PDO;

/**
 * @var User
 * @property int $id
 * @property string $expired_at
 * @property string $token
 * @property string $user_id
 * @property string $used_at
 * @property string $created_at
 * @property string $updated_at
 */

class EmailVerificationTokenRepository {
    public function __construct(private PDO $pdo) {}

    public function getToken(string $token)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM email_verification_tokens WHERE token = :token");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }

    public function create(string $tokenHash, int $userId, \DateTimeImmutable $expiredAt): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO email_verification_tokens (
                token, 
                user_id, 
                expired_at
            ) 
            VALUES (
                :token,
                :user_id,
                :expired_at
            )"
        );
        $stmt->execute([
            'token' => $tokenHash,
            'user_id' => $userId,
            'expired_at' => $expiredAt->format('Y-m-d H:i:s'),
        ]);
        $id = (int) $this->pdo->lastInsertId();
    }

    public function tokenUsed(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE email_verification_tokens SET used_at = NOW() WHERE id = :id"
        );
        $stmt->execute([
            'id' => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function deleteExpiredTokens(): int
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM email_verification_tokens WHERE expired_at < NOW()"
        );
        $stmt->execute();
        return $stmt->rowCount();
    }
}