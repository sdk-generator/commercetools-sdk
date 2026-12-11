<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CloudEventsFormat extends \CommercetoolsSDK\DTOs\Delivery\Format
{
    public const array REQUIRED_FIELDS = [
        'cloudEventsVersion',
        'type',
    ];

    public \CommercetoolsSDK\Enums\CloudEventsVersionEnum $cloudEventsVersion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cloudEventsVersion' => is_string($value) ? $this->cloudEventsVersion = \CommercetoolsSDK\Enums\CloudEventsVersionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
