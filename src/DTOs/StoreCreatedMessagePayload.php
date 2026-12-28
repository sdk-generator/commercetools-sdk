<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ChannelReferenceArray, LocalizedString, ProductSelectionSettingArray, StoreCountryArray, Strings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreCountryArray $countries;

    public CustomFields $custom;

    #[Required]
    public ChannelReferenceArray $distributionChannels;

    public Strings $languages;

    public LocalizedString $name;

    #[Required]
    public ProductSelectionSettingArray $productSelections;

    #[Required]
    public ChannelReferenceArray $supplyChannels;
}
