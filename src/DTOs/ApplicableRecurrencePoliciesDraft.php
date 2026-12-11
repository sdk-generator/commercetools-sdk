<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ApplicableRecurrencePoliciesDraft extends \CommercetoolsSDK\DTOs\RecurringOrder\ScopeDraft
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
     *
     * If a Recurrence Policy does not exist, a [ReferencedResourceNotFound](ctp:api:type:ReferencedResourceNotFoundError) error will be returned.
     *
     * If fewer or more Recurrence Policies are provided, an [InvalidOperation](ctp:api:type:InvalidOperationError) error will be returned.
     */
    public \CommercetoolsSDK\Collections\RecurrencePolicy\ResourceIdentifierArray $recurrencePolicies {
        set {
            $this->assigning('recurrencePolicies', $value);
            $this->recurrencePolicies = $value;
        }
    }
}
