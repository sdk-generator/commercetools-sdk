<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetAuthenticationModeAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'authenticationMode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\AuthenticationMode\McpServerEnum $authenticationMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AuthenticationMode\McpServerEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
