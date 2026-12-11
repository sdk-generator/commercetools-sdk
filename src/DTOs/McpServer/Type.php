<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Describes an MCP Server type and one of its major versions, including the catalog of tools available for it. Use this catalog to discover which tools you can enable on a [McpServer](ctp:api:type:McpServer) of this type.
 */
final class Type extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'majorVersion',
        'tools',
        'type',
    ];

    /**
     * Major version of the MCP Server type, such as `v4`.
     */
    public string $majorVersion;
    /**
     * Tools available for this MCP Server type and major version.
     */
    public \CommercetoolsSDK\Collections\McpServer\TypeToolArray $tools;
    /**
     * Identifier of the MCP Server type, such as `CommerceMCP`.
     */
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'majorVersion' => is_string($value) ? $this->majorVersion = $value : parent::assignMember($name, $value),
            'tools' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tools = new \CommercetoolsSDK\Collections\McpServer\TypeToolArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\McpServer\TypeTool::class)) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
