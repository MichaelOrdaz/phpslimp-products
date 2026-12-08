<?php

namespace App\Services;

use App\Interfaces\VerificationMailerInterface;

class PhpMailerService implements VerificationMailerInterface
{
    public function __construct(
        private \PHPMailer\PHPMailer\PHPMailer $mailer
    ) {}

    public function sendVerificationEmail(string $email, string $plainToken): void
    {
        $url = "http://localhost:8080/api/verify?token=$plainToken";

        $this->mailer->addAddress($email);
        $this->mailer->Subject = 'Verify your email address';
        $this->mailer->Body = "Please click the following link to verify your email address: $url";
        $this->mailer->send();
    }
}