<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SetCustomerGroupAssignmentsAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'customerGroupAssignments',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Customer Groups to assign the Customer to.
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray $customerGroupAssignments;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignmentDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
