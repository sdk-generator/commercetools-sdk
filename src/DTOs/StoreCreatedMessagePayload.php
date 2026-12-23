<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LocalizedString, StoreCreatedMessagePayloadCountries, StoreCreatedMessagePayloadDistributionChannels,
    StoreCreatedMessagePayloadProductSelections, StoreCreatedMessagePayloadSupplyChannels, Strings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreCreatedMessagePayloadCountries $countries;

    public CustomFields $custom;

    #[Required]
    public StoreCreatedMessagePayloadDistributionChannels $distributionChannels;

    public Strings $languages;

    public LocalizedString $name;

    #[Required]
    public StoreCreatedMessagePayloadProductSelections $productSelections;

    #[Required]
    public StoreCreatedMessagePayloadSupplyChannels $supplyChannels;
}
