<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CartsConfiguration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'deleteDaysAfterLastModification',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
    ];

    /**
     * Indicates if country _- no state_ Tax Rate fallback should be used when a shipping address state is not explicitly covered in the rates lists of all Tax Categories of a Cart Line Items. This field may not be present on Projects created before June 2020.
     */
    public bool $countryTaxRateFallbackEnabled;
    /**
     * Default value for the `deleteDaysAfterLastModification` parameter of the [CartDraft](ctp:api:type:CartDraft) and [MyCartDraft](ctp:api:type:MyCartDraft).
     *
     * - If a [ChangeSubscription](ctp:api:type:ChangeSubscription) for Carts exists, a [ResourceDeletedDeliveryPayload](ctp:api:type:ResourceDeletedDeliveryPayload) is sent upon deletion of a Cart.
     * - Carts with [CartOrigin](ctp:api:type:CartOrigin) `Quote` or `RecurringOrder` are not affected by this configuration value.
     * - Changing this value doesn't affect the retention of existing Carts. To update an existing Cart's retention use [`setDeleteDaysAfterLastModification`](/projects/carts#set-deletedaysafterlastmodification) on the Carts API.
     * Format: int64
     */
    public int $deleteDaysAfterLastModification {
        set {
            $this->assigning('deleteDaysAfterLastModification', $value);
            $this->deleteDaysAfterLastModification = $value;
        }
    }
    /**
     * Default value for the `priceRoundingMode` parameter of the [CartDraft](ctp:api:type:CartDraft).
     * Indicates how the total prices on [LineItems](ctp:api:type:LineItem) and [CustomLineItems](ctp:api:type:CustomLineItem) are rounded when calculated.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $priceRoundingMode;
    /**
     * Default value for the `taxRoundingMode` parameter of the [CartDraft](ctp:api:type:CartDraft).
     * Indicates how monetary values are rounded when calculating taxes for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $taxRoundingMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countryTaxRateFallbackEnabled' => is_bool($value) ? $this->countryTaxRateFallbackEnabled = $value : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
