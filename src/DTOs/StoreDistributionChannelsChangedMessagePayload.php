<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    StoreDistributionChannelsChangedMessagePayloadAddedDistributionChannels,
    StoreDistributionChannelsChangedMessagePayloadRemovedDistributionChannels
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreDistributionChannelsChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreDistributionChannelsChangedMessagePayloadAddedDistributionChannels $addedDistributionChannels;

    public StoreDistributionChannelsChangedMessagePayloadRemovedDistributionChannels $removedDistributionChannels;
}
