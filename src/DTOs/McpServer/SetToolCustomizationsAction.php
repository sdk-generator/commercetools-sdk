<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetToolCustomizationsAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'toolCustomizations',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New list of tool customizations. Replaces the existing list entirely.
     */
    public \CommercetoolsSDK\Collections\ToolCustomizationArray $toolCustomizations;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'toolCustomizations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->toolCustomizations = new \CommercetoolsSDK\Collections\ToolCustomizationArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ToolCustomization::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
