<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PaymentStateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'paymentState',
        'type',
    ];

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
