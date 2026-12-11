<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AssociateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRoleAssignments',
        'customer',
    ];

    protected const array VALIDATION = [
        'associateRoleAssignments' => [
            'minItems' => 1,
            'maxItems' => 5,
        ],
    ];

    /**
     * Roles assigned to the Associate within a Business Unit.
     */
    public \CommercetoolsSDK\Collections\AssociateRole\AssignmentDraftArray $associateRoleAssignments {
        set {
            $this->assigning('associateRoleAssignments', $value);
            $this->associateRoleAssignments = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $customer;
    /**
     * Deprecated type. Use `associateRoleAssignments` instead.
     */
    public \CommercetoolsSDK\Collections\DeprecatedEnumArray $roles;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRoleAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->associateRoleAssignments = new \CommercetoolsSDK\Collections\AssociateRole\AssignmentDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
