<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class AddReturnInfoAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'items',
    ];

    protected const array VALIDATION = [
        'items' => [
            'minItems' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Items to be returned.
     * Must not be empty.
     */
    public \CommercetoolsSDK\Collections\ReturnItemDraftArray $items {
        set {
            $this->assigning('items', $value);
            $this->items = $value;
        }
    }
    /**
     * Value to set.
     * If not set, it defaults to the current date and time.
     * Format: date-time
     */
    public string $returnDate;
    /**
     * Value to set.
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
