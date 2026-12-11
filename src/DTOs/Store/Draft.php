<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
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
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * ResourceIdentifier of a Channel with `ProductDistribution` [ChannelRoleEnum](ctp:api:type:ChannelRoleEnum).
     *
     * If the referenced Channel does not have this role, a [MissingRoleOnChannel](ctp:api:type:MissingRoleOnChannelError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Channel\ResourceIdentifierArray $distributionChannels {
        set {
            $this->assigning('distributionChannels', $value);
            $this->distributionChannels = $value;
        }
    }
    /**
     * User-defined unique and immutable identifier for the Store.
     * Keys can only contain alphanumeric characters, underscores, and hyphens.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Languages defined in [Project](ctp:api:type:Project). Only languages defined in the Project can be used.
     *
     * If a language is not configured for the Project, a [ProjectNotConfiguredForLanguages](ctp:api:type:ProjectNotConfiguredForLanguagesError) error is returned.
     */
    public \TypedArray\StringArray $languages;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Controls availability of Products for this Store via active/inactive Product Selections:
     *
     * - Leave empty if all Products in the [Project](ctp:api:type:Project) should be available in this Store.
     * - If only `inactive` Product Selections with `IndividualExclusion` [ProductSelectionMode](ctp:api:type:ProductSelectionMode) are provided, all the Products are available in this Store.
     * - If all the Product Selections provided are `inactive` and there's at least a Product Selection of mode `Individual`, no Product is available in this Store.
     * - If at least an `active` Product Selection is provided, only `active` Product Selections are considered to compute the availability in this Store.
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingDraftArray $productSelections {
        set {
            $this->assigning('productSelections', $value);
            $this->productSelections = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Storefront $storefront;
    /**
     * ResourceIdentifier of a Channel with `InventorySupply` [ChannelRoleEnum](ctp:api:type:ChannelRoleEnum).
     *
     * If the referenced Channel does not have this role, a [MissingRoleOnChannel](ctp:api:type:MissingRoleOnChannelError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Channel\ResourceIdentifierArray $supplyChannels {
        set {
            $this->assigning('supplyChannels', $value);
            $this->supplyChannels = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->countries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            'productSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->productSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSettingDraft::class)) : parent::assignMember($name, $value),
            'storefront' => $value instanceof \stdClass ? $this->storefront = new \CommercetoolsSDK\DTOs\Storefront($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
