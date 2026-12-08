<?php
namespace App\Services;

use App\Exceptions\CustomErrorException;
use App\Interfaces\VerificationMailerInterface;
use App\Respositories\EmailVerificationTokenRepository;
use App\Respositories\UserRepository;
use DateTime;
use DateTimeImmutable;
use PDO;

class RegisterUserService
{
    public function __construct(
        private VerificationMailerInterface $mailerService,
        private UserRepository $users,
        private EmailVerificationTokenRepository $emailVerificationTokens,
        private PDO $pdo,
        private readonly int $tokenTtlMinutes = 5,
    ) {}

    public function register(string $email, string $plainPassword)
    {
        $normalizedEmail = mb_strtolower(trim($email));

        if ($this->users->findByEmail($normalizedEmail)  !== null) {
            throw new CustomErrorException('El email ya esta registrado', 400);
        }

        try {
            $this->pdo->beginTransaction();
            // create user
            $passHash = password_hash($plainPassword, PASSWORD_DEFAULT);
            $userId = $this->users->register($normalizedEmail, $passHash);

            // create token email verification
            $token = random_bytes(32);
            $plainToken = bin2hex($token);
            $tokenHash = hash('sha256', $plainToken);
            $expiredAt = new DateTimeImmutable('+' . $this->tokenTtlMinutes . ' minutes');
            $this->emailVerificationTokens->create($tokenHash, $userId, $expiredAt);

            $this->mailerService->sendVerificationEmail($normalizedEmail, $plainToken);

            $this->pdo->commit();

            return ['email' => $normalizedEmail, 'expiratedAt' => $expiredAt];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function verifyEmail(string $plainToken)
    {
        $tokenRecord = $this->emailVerificationTokens->getToken(hash('sha256', $plainToken));

        if ($tokenRecord === null || $tokenRecord->used_at !== null) {
            throw new CustomErrorException('Token invalido', 400);
        }

        $now = new DateTime();
        $expiredAt = new DateTime($tokenRecord->expired_at);

        if ($expiredAt < $now) {
            throw new CustomErrorException('Token expirado', 400);
        }

        try {
            $this->pdo->beginTransaction();
            
            $user = $this->users->find((int) $tokenRecord->user_id);
            $this->users->verify((int) $user->id);
            $user = $this->users->find((int) $tokenRecord->user_id);

            $this->emailVerificationTokens->tokenUsed($tokenRecord->id);
            $this->pdo->commit();

            return ['email' => $user->email, 'verified_at' => $user->verified_at];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function resendVerification(string $email)
    {
        /**
         1 verificar que el email exista en users
         2. invaldar todos los tokens de email_verification_tokens que no esten usados, borrarlo
         3. generar un nuevo token
         4. guardar el token en email_verification_tokens
         5 enviar por email el token
         */

        $normalizedEmail = mb_strtolower(trim($email));

        $user = $this->users->findByEmail($normalizedEmail);
        if (!$user) {
            throw new CustomErrorException('El email no esta registrado', 400);
        } elseif ($user->verified_at !== null) {
            throw new CustomErrorException('El email ya esta verificado', 400);
        }

        $token = random_bytes(32);
        $plainToken = bin2hex($token);
        $tokenHash = hash('sha256', $plainToken);

        try {
            $this->pdo->beginTransaction();

            $this->emailVerificationTokens->deleteExpiredTokens();
            // create token email verification
            $expiredAt = new DateTimeImmutable('+' . $this->tokenTtlMinutes . ' minutes');
            $this->emailVerificationTokens->create($tokenHash, $user->id, $expiredAt);

            $this->mailerService->sendVerificationEmail($normalizedEmail, $plainToken);

            $this->pdo->commit();

            return ['email' => $normalizedEmail, 'expiratedAt' => $expiredAt];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}