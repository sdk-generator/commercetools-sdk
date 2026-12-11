<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class SetStoresAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stores',
    ];

    protected const array VALIDATION = [
        'stores' => [
            'maxItems' => 100,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ResourceIdentifiers of the Stores to set.
     * Overrides the current list of Stores.
     * Set to an empty array to remove all existing values.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores {
        set {
            $this->assigning('stores', $value);
            $this->stores = $value;
        }
    }
}
