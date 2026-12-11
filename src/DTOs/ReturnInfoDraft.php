<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReturnInfoDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
    ];

    /**
     * Information on the Line Items or Custom Line Items returned.
     */
    public \CommercetoolsSDK\Collections\ReturnItemDraftArray $items;
    /**
     * Date and time (UTC) the return is initiated.
     * Format: date-time
     */
    public string $returnDate;
    /**
     * User-defined identifier for tracking the return.
     */
    public string $returnTrackingId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\ReturnItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ReturnItemDraft::class)) : parent::assignMember($name, $value),
            'returnDate' => is_string($value) ? $this->returnDate = $value : parent::assignMember($name, $value),
            'returnTrackingId' => is_string($value) ? $this->returnTrackingId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
