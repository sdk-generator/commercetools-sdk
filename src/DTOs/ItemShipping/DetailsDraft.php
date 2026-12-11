<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ItemShipping;

/**
 * For order creation and updates, the sum of the `targets` must match the quantity of the Line Items or Custom Line Items.
 */
final class DetailsDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'targets',
    ];

    /**
     * Holds information on the quantity of Line Items or Custom Line Items and the address it is shipped.
     *
     * If multiple shipping addresses are present for a Line Item or Custom Line Item, sub-quantities must be specified.
     */
    public \CommercetoolsSDK\Collections\ItemShipping\TargetArray $targets;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'targets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->targets = new \CommercetoolsSDK\Collections\ItemShipping\TargetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemShipping\Target::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
