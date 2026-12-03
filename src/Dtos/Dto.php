<?php
namespace App\Dtos;

use App\Exceptions\CustomErrorException;
use Respect\Validation\Exceptions\ValidationException;

abstract class Dto
{
    protected static function validate(array $data, array $rules): void
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            try {
                $rule->assert($data[$field] ?? null);
            } catch (ValidationException $e) {
                $errors[$field] = [$e->getMessage()];
            }
        }

        if ($errors) {
            throw new CustomErrorException(json_encode($errors));
        }
    }

    protected static function trimStrings(array $data): array
    {
        return array_map(
            fn ($value) => is_string($value) ? trim($value) : $value,
            $data
        );
    }
}