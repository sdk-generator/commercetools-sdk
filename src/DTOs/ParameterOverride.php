<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Override applied to a single parameter of a tool's input schema. At least one of `description`, `const`, `default`, or `allowedTypes` must be present. `const` is mutually exclusive with both `default` and `allowedTypes`. Parameter values are JSON values.
 */
final class ParameterOverride extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    /**
     * Restricts accepted values to this set. Mutually exclusive with `const`.
     *
     * @var list<mixed>
     */
    public array $allowedTypes;
    /**
     * Pins the parameter to a fixed value. Mutually exclusive with `default` and `allowedTypes`.
     */
    public mixed $const;
    /**
     * Default value applied when the caller omits the parameter. Mutually exclusive with `const`.
     */
    public mixed $default;
    /**
     * Replacement description for the parameter, shown to the AI agent.
     */
    public string $description;
    /**
     * Name of the parameter in the tool's input schema to override.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
