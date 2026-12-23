<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ShippingMethodDraftStores, ShippingMethodDraftZoneRates};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ShippingMethodDraft extends DTO
{
    public bool $active;

    public string $carrier;

    public CustomFieldsDraft $custom;

    public string $description;

    #[Required]
    public bool $isDefault;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LocalizedString $localizedDescription;

    public LocalizedString $localizedName;

    #[Required]
    public string $name;

    public string $predicate;

    #[Items(max: 100)]
    public ShippingMethodDraftStores $stores;

    #[Required]
    public TaxCategoryResourceIdentifier $taxCategory;

    #[Required]
    public ShippingMethodDraftZoneRates $zoneRates;
}
