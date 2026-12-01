<?php

namespace App\Support;

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Unique;

final class ProfileValidation
{
    use ProfileValidationRules;

    /** @return array<string, array<int, Unique|ValidationRule|array<mixed>|string>> */
    public function rules(?int $userId = null): array
    {
        return $this->profileRules($userId);
    }
}
