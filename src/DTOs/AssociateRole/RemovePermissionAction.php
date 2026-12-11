<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class RemovePermissionAction extends \CommercetoolsSDK\DTOs\AssociateRole\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'permission',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\PermissionEnum $permission;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'permission' => is_string($value) ? $this->permission = \CommercetoolsSDK\Enums\PermissionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
