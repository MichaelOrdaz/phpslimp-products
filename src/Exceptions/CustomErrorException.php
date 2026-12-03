<?php
namespace App\Exceptions;

use RuntimeException;
use Throwable;

class CustomErrorException extends RuntimeException {
    public function __construct(string $message = "", int $code = 400, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}