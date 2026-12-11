<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ItemShipping;

final class Details extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'targets',
        'valid',
    ];

    /**
     * Holds information on the quantity of Line Items or Custom Line Items and the address it is shipped.
     */
    public \CommercetoolsSDK\Collections\ItemShipping\TargetArray $targets;
    /**
     * Whether the quantity of Line Items or Custom Line Items is equal to the sum of sub-quantities defined in `targets`.
     *   Ordering a Cart when the value is `false` returns an [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError) error.
     */
    public bool $valid;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'targets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->targets = new \CommercetoolsSDK\Collections\ItemShipping\TargetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemShipping\Target::class)) : parent::assignMember($name, $value),
            'valid' => is_bool($value) ? $this->valid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
