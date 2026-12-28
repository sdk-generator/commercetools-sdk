<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class StoreSetDistributionChannelsAction extends DTO
{
    #[Required]
    public string $action;

    #[Length(max: 100)]
    public ChannelResourceIdentifierArray $distributionChannels;
}
