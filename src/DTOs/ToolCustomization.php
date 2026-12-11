<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Customization applied to a single tool at `tools/list` and `tools/call` time. At least one of `description` or a non-empty `parameters` list must be present; a customization with neither has no effect and is rejected. Parameter names within `parameters` must be unique.
 */
final class ToolCustomization extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tool',
    ];

    /**
     * Replacement description for the tool, shown to the AI agent.
     */
    public string $description;
    /**
     * Overrides applied to individual parameters of the tool's input schema.
     */
    public \CommercetoolsSDK\Collections\ParameterOverrideArray $parameters;
    public \CommercetoolsSDK\Enums\ToolEnum $tool;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'parameters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->parameters = new \CommercetoolsSDK\Collections\ParameterOverrideArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ParameterOverride::class)) : parent::assignMember($name, $value),
            'tool' => is_string($value) ? $this->tool = \CommercetoolsSDK\Enums\ToolEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
