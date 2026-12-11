<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodInfoInterfaceSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Payment interface of the Payment Method after the [Set MethodInfo Interface](ctp:api:type:PaymentSetMethodInfoInterfaceAction) update action.
     */
    public string $interface;
    /**
     * Payment interface of the Payment Method before the [Set MethodInfo Interface](ctp:api:type:PaymentSetMethodInfoInterfaceAction) update action.
     */
    public string $oldInterface;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interface' => is_string($value) ? $this->interface = $value : parent::assignMember($name, $value),
            'oldInterface' => is_string($value) ? $this->oldInterface = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
