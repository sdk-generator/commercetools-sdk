<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountStoresSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'stores',
        'type',
    ];

    /**
     * [Stores](ctp:api:type:Store) of the [Cart Discount](ctp:api:type:CartDiscount) after the [Set Stores](ctp:api:type:CartDiscountSetStoresAction) update action.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
