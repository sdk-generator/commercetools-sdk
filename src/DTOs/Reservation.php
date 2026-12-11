<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Reservation extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'expiresAt',
        'id',
        'inventoryEntry',
        'lastModifiedAt',
        'lineItemId',
        'owner',
        'quantity',
        'state',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * Date and time (UTC) the Reservation will no longer be valid. It can take a few minutes after expiry
     * for the `state` to be updated to `Expired` and the stock to be released.
     * Format: date-time
     */
    public string $expiresAt;
    public \CommercetoolsSDK\DTOs\InventoryEntry\Reference $inventoryEntry;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Unique identifier of the LineItem this Reservation is associated with.
     */
    public string $lineItemId;
    public \CommercetoolsSDK\DTOs\Reference $owner;
    /**
     * The quantity of inventory that is reserved.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\Enums\ReservationStateEnum $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\ReservationStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
