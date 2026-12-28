<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StoreResourceIdentifierArray, ZoneRateDraftArray};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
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

    #[Length(max: 100)]
    public StoreResourceIdentifierArray $stores;

    #[Required]
    public TaxCategoryResourceIdentifier $taxCategory;

    #[Required]
    public ZoneRateDraftArray $zoneRates;
}
