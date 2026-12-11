<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class TransactionStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'state',
        'transactionId',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\State\TransactionEnum $state;
    /**
     * Unique identifier for the [Transaction](ctp:api:type:Transaction) for which the [Transaction State](ctp:api:type:TransactionState) changed.
     */
    public string $transactionId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\State\TransactionEnum::from($value) : parent::assignMember($name, $value),
            'transactionId' => is_string($value) ? $this->transactionId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
