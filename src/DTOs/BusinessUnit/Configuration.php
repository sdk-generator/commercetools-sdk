<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class Configuration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'myBusinessUnitStatusOnCreation',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\KeyReference $myBusinessUnitAssociateRoleOnCreation;
    /**
     * Status of Business Units created using the [My Business Unit endpoint](ctp:api:endpoint:/{projectKey}/me/business-units:POST).
     */
    public \CommercetoolsSDK\Enums\RuleStatusEnum $myBusinessUnitStatusOnCreation;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'myBusinessUnitAssociateRoleOnCreation' => $value instanceof \stdClass ? $this->myBusinessUnitAssociateRoleOnCreation = new \CommercetoolsSDK\DTOs\AssociateRole\KeyReference($value) : parent::assignMember($name, $value),
            'myBusinessUnitStatusOnCreation' => is_string($value) ? $this->myBusinessUnitStatusOnCreation = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
