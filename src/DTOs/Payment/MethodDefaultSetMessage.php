<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodDefaultSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'default',
        'id',
        'lastModifiedAt',
        'oldDefault',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Default Payment Method after the [Set Default](ctp:api:type:PaymentMethodSetDefaultAction) update action.
     */
    public bool $default;
    /**
     * Default Payment Method before the [Set Default](ctp:api:type:PaymentMethodSetDefaultAction) update action.
     */
    public bool $oldDefault;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'oldDefault' => is_bool($value) ? $this->oldDefault = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
