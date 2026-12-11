<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Draft representation for creating a new MCP Server.
 */
final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'mcpServer',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Determines how AI agents authenticate when connecting to the MCP Server.
     */
    public \CommercetoolsSDK\Enums\AuthenticationMode\McpServerEnum $authenticationMode;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier for the MCP Server. Must be unique within the Project.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\McpServer\ConfigDraft $mcpServer;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * State of the MCP Server.
     */
    public \CommercetoolsSDK\Enums\InheritanceModeEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AuthenticationMode\McpServerEnum::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\InheritanceModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
