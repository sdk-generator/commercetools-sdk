<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StoreKeyReferenceArray, ZoneRateArray};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ShippingMethod extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public bool $active;

    public string $carrier;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public string $description;

    #[Required]
    public bool $isDefault;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $localizedDescription;

    public LocalizedString $localizedName;

    #[Required]
    public string $name;

    public string $predicate;

    #[Required, Length(max: 100)]
    public StoreKeyReferenceArray $stores;

    #[Required]
    public TaxCategoryReference $taxCategory;

    #[Required]
    public ZoneRateArray $zoneRates;
}
