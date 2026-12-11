<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceDiscountsSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
        'updatedPrices',
    ];

    /**
     * Array containing details about the [Embedded Prices](ctp:api:type:Price) that were updated.
     */
    public \CommercetoolsSDK\Collections\Product\PriceDiscountsSetUpdatedPriceArray $updatedPrices;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'updatedPrices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->updatedPrices = new \CommercetoolsSDK\Collections\Product\PriceDiscountsSetUpdatedPriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\PriceDiscountsSetUpdatedPrice::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
