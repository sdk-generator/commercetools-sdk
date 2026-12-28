<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ChannelReferenceArray, LocalizedString, ProductSelectionSettingArray, StoreCountryArray, Strings
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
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
    public StoreCountryArray $countries;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required, Length(max: 100)]
    public ChannelReferenceArray $distributionChannels;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public Strings $languages;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $name;

    #[Required, Length(max: 100)]
    public ProductSelectionSettingArray $productSelections;

    public Storefront $storefront;

    #[Required, Length(max: 100)]
    public ChannelReferenceArray $supplyChannels;
}
