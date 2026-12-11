<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Represents a financial transaction typically created as a result of a notification from the payment service.
 */
final class Transaction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'id',
        'state',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $amount;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Unique identifier of the Transaction.
     */
    public string $id;
    /**
     * Identifier used by the interface that manages the Transaction (usually the PSP).
     * If a matching interaction was logged in the `interfaceInteractions` array, the corresponding interaction can be found with this ID.
     */
    public string $interactionId;
    /**
     * Identifier used by the payment service that processes the Payment (for example, a PSP) in the current transaction.
     */
    public string $interfaceId;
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
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'interactionId' => is_string($value) ? $this->interactionId = $value : parent::assignMember($name, $value),
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\State\TransactionEnum::from($value) : parent::assignMember($name, $value),
            'timestamp' => is_string($value) ? $this->timestamp = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\TransactionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
