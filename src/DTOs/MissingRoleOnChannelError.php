<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class MissingRoleOnChannelError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'missingRole',
    ];

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $channel;
    public \CommercetoolsSDK\Enums\Role\ChannelEnum $missingRole;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'missingRole' => is_string($value) ? $this->missingRole = \CommercetoolsSDK\Enums\Role\ChannelEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
