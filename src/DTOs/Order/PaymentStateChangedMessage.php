<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PaymentStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'paymentState',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\State\PaymentEnum $oldPaymentState;
    public \CommercetoolsSDK\Enums\State\PaymentEnum $paymentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldPaymentState' => is_string($value) ? $this->oldPaymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
