<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class AssignmentDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\ResourceIdentifier $associateRole;
    /**
     * Determines whether the AssociateRoleAssignment can be inherited by child Business Units.
     */
    public \CommercetoolsSDK\Enums\InheritanceModeEnum $inheritance;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'inheritance' => is_string($value) ? $this->inheritance = \CommercetoolsSDK\Enums\InheritanceModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
