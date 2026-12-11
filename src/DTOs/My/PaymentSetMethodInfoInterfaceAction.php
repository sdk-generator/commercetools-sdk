<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentSetMethodInfoInterfaceAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'interface',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * Once set, the `paymentInterface` of the `paymentMethodInfo` cannot be changed.
     */
    public string $interface;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interface' => is_string($value) ? $this->interface = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
