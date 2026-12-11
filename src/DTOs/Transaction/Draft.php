<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Transaction;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Money $amount;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Identifier used by the payment service that manages the Transaction.
     * Can be used to correlate the Transaction to an interface interaction.
     */
    public string $interactionId;
    /**
     * Identifier used by the payment service that processes the Payment (for example, a PSP) in the current transaction.
     */
    public string $interfaceId;
    /**
     * State of the Transaction.
     */
    public \CommercetoolsSDK\Enums\State\TransactionEnum $state;
    /**
     * Date and time (UTC) the Transaction took place.
     * Format: date-time
     */
    public string $timestamp;
    public \CommercetoolsSDK\Enums\Type\TransactionEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'interactionId' => is_string($value) ? $this->interactionId = $value : parent::assignMember($name, $value),
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\State\TransactionEnum::from($value) : parent::assignMember($name, $value),
            'timestamp' => is_string($value) ? $this->timestamp = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\TransactionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
