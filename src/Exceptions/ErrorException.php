<?php

use RuntimeException;

class ErrorException extends RuntimeException {
    #[Override]
    public function __construct(string $message = "", int $code = 400, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}