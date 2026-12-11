<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class StatusChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'active',
        'type',
    ];

    public \CommercetoolsSDK\Enums\RuleStatusEnum $active;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_string($value) ? $this->active = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
