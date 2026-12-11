<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodSetDefaultAction extends \CommercetoolsSDK\DTOs\Payment\MethodUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'default',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     */
    public bool $default;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
