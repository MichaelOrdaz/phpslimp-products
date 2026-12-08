<?php

namespace App\Interfaces;

interface VerificationMailerInterface
{
    public function sendVerificationEmail(string $email, string $plainToken): void;
}