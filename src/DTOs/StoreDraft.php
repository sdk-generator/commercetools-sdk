<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LocalizedString, StoreDraftCountries, StoreDraftDistributionChannels, StoreDraftProductSelections,
    StoreDraftSupplyChannels, Strings
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class StoreDraft extends DTO
{
    public StoreDraftCountries $countries;

    public CustomFieldsDraft $custom;

    #[Items(max: 100)]
    public StoreDraftDistributionChannels $distributionChannels;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public Strings $languages;

    public LocalizedString $name;

    #[Items(max: 100)]
    public StoreDraftProductSelections $productSelections;

    public Storefront $storefront;

    #[Items(max: 100)]
    public StoreDraftSupplyChannels $supplyChannels;
}
