<?php

namespace App\Support;

use App\Concerns\PasswordValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Password;

final class PasswordValidation
{
    use PasswordValidationRules;

    /** @return array<int, Password|ValidationRule|array<mixed>|string> */
    public function current(): array
    {
        return $this->currentPasswordRules();
    }

    /** @return array<int, Password|ValidationRule|array<mixed>|string> */
    public function new(): array
    {
        return $this->passwordRules();
    }
}
