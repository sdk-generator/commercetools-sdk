<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ApplicableRecurrencePolicies extends \CommercetoolsSDK\DTOs\RecurringOrder\Scope
{
    public const array REQUIRED_FIELDS = [
        'recurrencePolicies',
        'type',
    ];

    protected const array VALIDATION = [
        'recurrencePolicies' => [
            'minItems' => 1,
            'maxItems' => 20,
        ],
    ];

    /**
     * Recurrence Policies for which the Cart Discount is valid.
     */
    public \CommercetoolsSDK\Collections\RecurrencePolicy\ReferenceArray $recurrencePolicies {
        set {
            $this->assigning('recurrencePolicies', $value);
            $this->recurrencePolicies = $value;
        }
    }
}
