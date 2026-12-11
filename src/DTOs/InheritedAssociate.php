<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class InheritedAssociate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRoleAssignments',
        'customer',
    ];

    /**
     * Inherited roles of the Associate within a Business Unit.
     */
    public \CommercetoolsSDK\Collections\InheritedAssociateRoleAssignmentArray $associateRoleAssignments;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRoleAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->associateRoleAssignments = new \CommercetoolsSDK\Collections\InheritedAssociateRoleAssignmentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\InheritedAssociateRoleAssignment::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
