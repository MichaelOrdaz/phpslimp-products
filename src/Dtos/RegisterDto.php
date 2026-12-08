<?php

namespace App\Dtos;

use Respect\Validation\ValidatorBuilder as v;

class RegisterDto extends Dto
{
    private function __construct(
        public readonly string $name,
        public readonly string $paternal_surname,
        public readonly string $maternal_surname,
        public readonly string $email,
        public readonly string $role,
    ) {}

    public static function fromArray(array $data): self
    {
        $data = self::trimStrings($data);

        self::validate($data, [
            'name' => v::stringType()->not(v::undef())->length(v::between(2, 100)),
            'paternal_surname' => v::stringType()->not(v::undef())->length(v::between(2, 100)),
            'maternal_surname' => v::stringType()->not(v::undef())->length(v::between(2, 100)),
            'email' => v::email()->not(v::undef())->length(v::lessThan(150)),
        ]);

        return new self(
            $data['name'],
            $data['paternal_surname'],
            $data['maternal_surname'],
            $data['email'],
            $data['role'],
        );
    }
}