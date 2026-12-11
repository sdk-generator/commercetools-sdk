<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class GroupAssignmentsSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customerGroupAssignments',
        'id',
        'lastModifiedAt',
        'oldCustomerGroupAssignments',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Customer Groups assigned to the Customer during the [Set CustomerGroupAssignments](ctp:api:type:CustomerSetCustomerGroupAssignmentsAction) update action.
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray $customerGroupAssignments;
    /**
     * Customer Groups assigned to the Customer before the [Set CustomerGroupAssignments](ctp:api:type:CustomerSetCustomerGroupAssignmentsAction) update action.
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray $oldCustomerGroupAssignments;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            'oldCustomerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->oldCustomerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
