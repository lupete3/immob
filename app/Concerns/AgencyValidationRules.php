<?php

namespace App\Concerns;

use Illuminate\Validation\Rule;

trait AgencyValidationRules
{
    /**
     * Get the validation rules for agency settings.
     *
     * @param  int|null  $agencyId
     * @return array<string, array<int, string>>
     */
    protected function agencyRules(?int $agencyId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'currency' => ['required', 'string', 'max:10'],
        ];
    }
}
