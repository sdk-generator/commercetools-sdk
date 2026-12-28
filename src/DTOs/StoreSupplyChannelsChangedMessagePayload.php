<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelReferenceArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreSupplyChannelsChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ChannelReferenceArray $addedSupplyChannels;

    public ChannelReferenceArray $removedSupplyChannels;
}
