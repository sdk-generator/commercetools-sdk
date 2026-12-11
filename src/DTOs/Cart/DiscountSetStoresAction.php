<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountSetStoresAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stores',
    ];

    protected const array VALIDATION = [
        'stores' => [
            'maxItems' => 500,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * [Stores](ctp:api:type:Store) to set.
     * Overrides the current list of Stores.
     * Set to an empty array to remove all existing values.
     *
     * If the referenced Stores exceed the [limit](/api/limits#cart-discounts-stores), a [MaxStoreReferencesReached](ctp:api:type:MaxStoreReferencesReachedError) error is returned.
     *
     * If the referenced Stores exceed the [limit](/api/limits#cart-discounts) for Cart Discounts that do not require a Discount Code, a [StoreCartDiscountsLimitReached](ctp:api:type:StoreCartDiscountsLimitReachedError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores {
        set {
            $this->assigning('stores', $value);
            $this->stores = $value;
        }
    }
}
