<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SetAuthenticationModeAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'authMode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum $authMode;
    /**
     * Required when `authMode` is `Password`.
     */
    public string $password;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authMode' => is_string($value) ? $this->authMode = \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum::from($value) : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
