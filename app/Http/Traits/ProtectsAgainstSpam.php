<?php

namespace App\Http\Traits;

use Closure;

trait ProtectsAgainstSpam
{
    /**
     * Honeypot + minimum-fill-time rules shared by public inquiry forms.
     * Forms render `company_website` (hidden from humans) and a
     * `form_started_at` timestamp; bots that fill the trap or submit
     * instantly are rejected.
     */
    protected function spamRules(): array
    {
        return [
            'company_website' => ['prohibited'],
            'form_started_at' => [
                'nullable',
                'integer',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value !== null && $value !== '' && (time() - (int) $value) < 3) {
                        $fail('Your submission was sent too quickly. Please try again.');
                    }
                },
            ],
        ];
    }
}
