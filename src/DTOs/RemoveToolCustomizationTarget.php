<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Identifies a [tool customization](ctp:api:type:ToolCustomization) to remove by its tool name.
 */
final class RemoveToolCustomizationTarget extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tool',
    ];

    public \CommercetoolsSDK\Enums\ToolEnum $tool;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tool' => is_string($value) ? $this->tool = \CommercetoolsSDK\Enums\ToolEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
