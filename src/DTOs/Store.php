<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LocalizedString, StoreCountries, StoreDistributionChannels, StoreProductSelections, StoreSupplyChannels, Strings
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Store extends DTO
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
    public StoreCountries $countries;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required, Items(max: 100)]
    public StoreDistributionChannels $distributionChannels;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public Strings $languages;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $name;

    #[Required, Items(max: 100)]
    public StoreProductSelections $productSelections;

    public Storefront $storefront;

    #[Required, Items(max: 100)]
    public StoreSupplyChannels $supplyChannels;
}
