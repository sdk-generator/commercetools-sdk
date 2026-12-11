<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StandalonePrice extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'active',
        'createdAt',
        'id',
        'lastModifiedAt',
        'sku',
        'value',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Whether the StandalonePrice is considered during [Product price selection](/api/projects/productProjections#product-price-selection).
     * If set to `false`, the StandalonePrice is not considered during [Product price selection](/api/projects/productProjections#product-price-selection) and any associated Line Items in a Cart cannot be ordered.
     */
    public bool $active;
    public \CommercetoolsSDK\DTOs\Channel\Reference $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Discounted\Price $discounted;
    /**
     * User-defined unique identifier of the StandalonePrice.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Reference $recurrencePolicy;
    /**
     * SKU of the [ProductVariant](ctp:api:type:ProductVariant) to which this Price is associated.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\StagedStandalonePrice $staged;
    /**
     * Price tiers if any are defined.
     *
     * If `discounted` is present, the tiered Price is ignored for a Product Variant.
     */
    public \CommercetoolsSDK\Collections\Price\TierArray $tiers;
    /**
     * Date from which the Price is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date until the Price is valid. Standalone Prices that are no longer valid are not automatically deleted, but they can be [deleted](/api/projects/standalone-prices#delete-standaloneprice) if necessary.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\Price($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => $value instanceof \stdClass ? $this->staged = new \CommercetoolsSDK\DTOs\StagedStandalonePrice($value) : parent::assignMember($name, $value),
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Price\TierArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Tier::class)) : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
