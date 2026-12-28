<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ChannelResourceIdentifierArray, LocalizedString, ProductSelectionSettingDraftArray, StoreCountryArray, Strings
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class StoreDraft extends DTO
{
    public StoreCountryArray $countries;

    public CustomFieldsDraft $custom;

    #[Length(max: 100)]
    public ChannelResourceIdentifierArray $distributionChannels;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public Strings $languages;

    public LocalizedString $name;

    #[Length(max: 100)]
    public ProductSelectionSettingDraftArray $productSelections;

    public Storefront $storefront;

    #[Length(max: 100)]
    public ChannelResourceIdentifierArray $supplyChannels;
}
