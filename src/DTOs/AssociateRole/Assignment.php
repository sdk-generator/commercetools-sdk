<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class Assignment extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
        'inheritance',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\KeyReference $associateRole;
    /**
     * Determines whether the AssociateRoleAssignment can be inherited by child Business Units.
     */
    public \CommercetoolsSDK\Enums\InheritanceModeEnum $inheritance;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRole' => $value instanceof \stdClass ? $this->associateRole = new \CommercetoolsSDK\DTOs\AssociateRole\KeyReference($value) : parent::assignMember($name, $value),
            'inheritance' => is_string($value) ? $this->inheritance = \CommercetoolsSDK\Enums\InheritanceModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
