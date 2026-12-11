<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class BusinessUnitAssociateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRoleAssignments',
        'customer',
        'version',
    ];

    protected const array VALIDATION = [
        'associateRoleAssignments' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Roles assigned to the new Associate within a Business Unit. Can only contain [AssociateRoles](ctp:api:type:AssociateRole) with the `buyerAssignable` property set to `true`.
     */
    public \CommercetoolsSDK\Collections\AssociateRole\AssignmentDraftArray $associateRoleAssignments {
        set {
            $this->assigning('associateRoleAssignments', $value);
            $this->associateRoleAssignments = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\My\CustomerDraft $customer;
    /**
     * Expected version of the BusinessUnit on which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRoleAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->associateRoleAssignments = new \CommercetoolsSDK\Collections\AssociateRole\AssignmentDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft::class)) : parent::assignMember($name, $value),
            'customer' => $value instanceof \stdClass ? $this->customer = new \CommercetoolsSDK\DTOs\My\CustomerDraft($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
