<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ShippingMethod extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'active',
        'createdAt',
        'id',
        'isDefault',
        'lastModifiedAt',
        'name',
        'stores',
        'taxCategory',
        'version',
        'zoneRates',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'stores' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Indicates if the ShippingMethod is active.
     *
     * If `true`, the ShippingMethod can be used during the creation or update of a Cart or Order.
     */
    public bool $active;
    /**
     * Name of the carrier that delivers the parcel, for example `DHL`.
     */
    public string $carrier;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Description of the ShippingMethod.
     */
    public string $description;
    /**
     * Whether this ShippingMethod is the [Project](ctp:api:type:Project)'s default ShippingMethod. When retrieving [matching Shipping Methods](/projects/shippingMethods#get-matching-shipping-methods), it is returned as the first item in the array. This flag does not automatically apply the Shipping Method to Carts.
     */
    public bool $isDefault;
    /**
     * User-defined unique identifier of the ShippingMethod.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $localizedDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $localizedName;
    /**
     * Unique name of the ShippingMethod within a [Project](ctp:api:type:Project).
     */
    public string $name;
    /**
     * Valid [Cart predicate](/projects/predicates#cart-predicates) to select a ShippingMethod for a Cart.
     */
    public string $predicate;
    /**
     * - If a value exists, the Shipping Method applies to [Carts](ctp:api:type:Cart) with a [Store](ctp:api:type:Store) that matches any Store in this field.
     * - If empty, the Shipping Method applies to all [Carts](ctp:api:type:Cart), irrespective of a Store.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores {
        set {
            $this->assigning('stores', $value);
            $this->stores = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\TaxCategory\Reference $taxCategory;
    /**
     * Defines [ShippingRates](ctp:api:type:ShippingRate) (prices) for specific Zones.
     */
    public \CommercetoolsSDK\Collections\Zone\RateArray $zoneRates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'carrier' => is_string($value) ? $this->carrier = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'isDefault' => is_bool($value) ? $this->isDefault = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            'zoneRates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->zoneRates = new \CommercetoolsSDK\Collections\Zone\RateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Zone\Rate::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
