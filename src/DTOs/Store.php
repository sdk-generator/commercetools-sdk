<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Store extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'countries',
        'createdAt',
        'distributionChannels',
        'id',
        'key',
        'languages',
        'lastModifiedAt',
        'productSelections',
        'supplyChannels',
        'version',
    ];

    protected const array VALIDATION = [
        'distributionChannels' => [
            'maxItems' => 100,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'productSelections' => [
            'maxItems' => 100,
        ],
        'supplyChannels' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Countries defined for the Store.
     */
    public \CommercetoolsSDK\Collections\Store\CountryArray $countries;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Product Distribution Channels allowed for the Store.
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $distributionChannels {
        set {
            $this->assigning('distributionChannels', $value);
            $this->distributionChannels = $value;
        }
    }
    /**
     * User-defined unique and immutable identifier for the Store.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Languages configured for the Store.
     */
    public \TypedArray\StringArray $languages;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Controls availability of Products for this Store via Product Selections:
     *
     * - Leave empty if all Products in the [Project](ctp:api:type:Project) should be available in this Store.
     * - If only `inactive` Product Selections with `IndividualExclusion` [ProductSelectionMode](ctp:api:type:ProductSelectionMode) are provided, all the Products are available in this Store.
     * - If all the Product Selections provided are `inactive` and there's at least a Product Selection of mode `Individual`, no Product is available in this Store.
     * - If at least an `active` Product Selection is provided, only `active` Product Selections are considered to compute the availability in this Store.
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingArray $productSelections {
        set {
            $this->assigning('productSelections', $value);
            $this->productSelections = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Storefront $storefront;
    /**
     * Inventory Supply Channels allowed for the Store.
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $supplyChannels {
        set {
            $this->assigning('supplyChannels', $value);
            $this->supplyChannels = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->countries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            'productSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->productSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSetting::class)) : parent::assignMember($name, $value),
            'storefront' => $value instanceof \stdClass ? $this->storefront = new \CommercetoolsSDK\DTOs\Storefront($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
