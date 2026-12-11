<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class RemoveToolAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'tool',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ToolEnum $tool;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tool' => is_string($value) ? $this->tool = \CommercetoolsSDK\Enums\ToolEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
