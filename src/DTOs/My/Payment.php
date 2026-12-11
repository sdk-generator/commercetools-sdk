<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class Payment extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amountPlanned',
        'id',
        'paymentMethodInfo',
        'transactions',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $amountPlanned;
    /**
     * [Anonymous session](ctp:api:type:AnonymousSession) associated with the Payment. Set automatically with a [token for an anonymous session](ctp:api:type:AnonymousSession). Either `customer` or `anonymousId` is present.
     */
    public string $anonymousId;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Unique identifier of the Payment.
     */
    public string $id;
    public \CommercetoolsSDK\DTOs\Payment\MethodInfo $paymentMethodInfo;
    /**
     * Financial transactions of the Payment. Each Transaction has a [TransactionType](ctp:api:type:TransactionType) and a [TransactionState](ctp:api:type:TransactionState).
     */
    public \CommercetoolsSDK\Collections\TransactionArray $transactions;
    /**
     * Current version of the Payment.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amountPlanned' => $value instanceof \stdClass ? $this->amountPlanned = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'paymentMethodInfo' => $value instanceof \stdClass ? $this->paymentMethodInfo = new \CommercetoolsSDK\DTOs\Payment\MethodInfo($value) : parent::assignMember($name, $value),
            'transactions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->transactions = new \CommercetoolsSDK\Collections\TransactionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Transaction::class)) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
