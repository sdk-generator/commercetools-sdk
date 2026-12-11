<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Connection configuration for creating or updating an MCP Server. The `type` discriminator determines the concrete configuration shape and the set of tools available for this MCP Server. Only [CommerceMcpServerConfigDraft](ctp:api:type:CommerceMcpServerConfigDraft) is supported.
 */
class ConfigDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'CommerceMCP' => 'CommercetoolsSDK\\DTOs\\CommerceMcpServerConfigDraft',
        'CommerceMcpServerConfigDraft' => 'CommercetoolsSDK\\DTOs\\CommerceMcpServerConfigDraft',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * MCP Server type. Determines the shape of the configuration and the set of tools available for this MCP Server.
     */
    public \CommercetoolsSDK\Enums\Type\ServerConfigEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\ServerConfigEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
