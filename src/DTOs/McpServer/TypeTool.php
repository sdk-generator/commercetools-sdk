<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Describes a single tool available for an MCP Server type and major version.
 */
final class TypeTool extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    /**
     * Human-readable description of what the tool does. Omitted when no description is available.
     */
    public string $description;
    /**
     * Group identifiers the tool belongs to, such as `all` or `read_all`. Empty when the tool belongs to no group.
     */
    public \TypedArray\StringArray $groups;
    /**
     * Identifier of the tool, such as `read_products` or `create_orders`. Matches a value of [McpServerTool](ctp:api:type:McpServerTool).
     */
    public string $name;
    /**
     * Whether the tool reads (`read`) or modifies (`write`) data.
     */
    public \CommercetoolsSDK\Enums\OperationTypeEnum $operationType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'groups' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->groups = $list : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'operationType' => is_string($value) ? $this->operationType = \CommercetoolsSDK\Enums\OperationTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
