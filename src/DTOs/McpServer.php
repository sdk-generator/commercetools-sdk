<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class McpServer extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'authenticationMode',
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'mcpServer',
        'state',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\Enums\AuthenticationMode\McpServerEnum $authenticationMode;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier of the MCP Server within a Project.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\McpServer\Config $mcpServer;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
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
