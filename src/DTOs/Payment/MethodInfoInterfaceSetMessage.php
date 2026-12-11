<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodInfoInterfaceSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
