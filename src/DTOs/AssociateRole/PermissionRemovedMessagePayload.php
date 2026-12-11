<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class PermissionRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'permission',
        'type',
    ];

    public \CommercetoolsSDK\Enums\PermissionEnum $permission;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'permission' => is_string($value) ? $this->permission = \CommercetoolsSDK\Enums\PermissionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
