<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Query;

final class Price extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    public \CommercetoolsSDK\DTOs\Channel\Reference $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Discounted\PriceDraft $discounted;
    /**
     * Unique identifier of the given Price.
     */
    public string $id;
    /**
     * Price tier applied when the minimum quantity for the [LineItem](ctp:api:type:LineItem) of a ProductVariant with the related Price is reached in a Cart.
     *
     * If `discounted` is specified, the tiered Price is ignored for a Product Variant.
     */
    public \CommercetoolsSDK\Collections\Price\TierDraftArray $tiers;
    /**
     * Date from which the given Price is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date until which the given Price is valid.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\Money $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\PriceDraft($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Price\TierDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\TierDraft::class)) : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
