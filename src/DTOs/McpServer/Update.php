<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Update payload for an MCP Server. Specifies the expected version and the update actions to apply.
 */
final class Update extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the MCP Server.
     */
    public \CommercetoolsSDK\Collections\McpServer\UpdateActionArray $actions;
    /**
     * Expected version of the MCP Server on which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error is returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
