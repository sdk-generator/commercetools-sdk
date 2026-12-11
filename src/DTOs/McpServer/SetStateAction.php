<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetStateAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'state',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\InheritanceModeEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\InheritanceModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
