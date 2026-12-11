<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodSetPaymentMethodStatusAction extends \CommercetoolsSDK\DTOs\Payment\MethodUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'paymentMethodStatus',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\RuleStatusEnum $paymentMethodStatus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'paymentMethodStatus' => is_string($value) ? $this->paymentMethodStatus = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
