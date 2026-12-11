<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Stores information about returns connected to an Order.
 */
final class ReturnInfo extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
    ];

    /**
     * Information on the Line Items or Custom Line Items returned.
     */
    public \CommercetoolsSDK\Collections\ReturnItemArray $items;
    /**
     * Date and time (UTC) the return is initiated.
     * Format: date-time
     */
    public string $returnDate;
    /**
     * User-defined identifier to track the return.
     */
    public string $returnTrackingId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnDate' => is_string($value) ? $this->returnDate = $value : parent::assignMember($name, $value),
            'returnTrackingId' => is_string($value) ? $this->returnTrackingId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
