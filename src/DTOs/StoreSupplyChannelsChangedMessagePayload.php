<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    StoreSupplyChannelsChangedMessagePayloadAddedSupplyChannels,
    StoreSupplyChannelsChangedMessagePayloadRemovedSupplyChannels
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreSupplyChannelsChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreSupplyChannelsChangedMessagePayloadAddedSupplyChannels $addedSupplyChannels;

    public StoreSupplyChannelsChangedMessagePayloadRemovedSupplyChannels $removedSupplyChannels;
}
