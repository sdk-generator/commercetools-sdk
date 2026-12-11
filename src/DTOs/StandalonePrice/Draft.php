<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'sku',
        'value',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Set to `false`, if the StandalonePrice should not be considered during [Product price selection](/api/projects/productProjections#product-price-selection).
     */
    public bool $active;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    public \CommercetoolsSDK\DTOs\Discounted\PriceDraft $discounted;
    /**
     * User-defined unique identifier for the StandalonePrice.
     *
     * If the value is used by another Standalone Price, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier $recurrencePolicy;
    /**
     * Specifies to which [ProductVariant](ctp:api:type:ProductVariant) the API associates this Price.
     * It is not validated to exist in product variants.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\StagedPriceDraft $staged;
    /**
     * Sets price tiers.
     *
     * If `discounted` is set, the tiered Price is ignored for a Product Variant.
     */
    public \CommercetoolsSDK\Collections\Price\TierDraftArray $tiers;
    /**
     * Sets the date from which the Price is valid. Must be at least 1 ms earlier than `validUntil`.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Sets the date until the Price is valid. Must be at least 1 ms later than `validFrom`. Standalone Prices that are no longer valid are not automatically deleted, but they can be [deleted](/api/projects/standalone-prices#delete-standaloneprice) if necessary.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\Money $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\PriceDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => $value instanceof \stdClass ? $this->staged = new \CommercetoolsSDK\DTOs\StagedPriceDraft($value) : parent::assignMember($name, $value),
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Price\TierDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\TierDraft::class)) : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
