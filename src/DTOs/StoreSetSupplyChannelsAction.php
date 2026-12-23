<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreSetSupplyChannelsActionSupplyChannels;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class StoreSetSupplyChannelsAction extends DTO
{
    #[Required]
    public string $action;

    #[Items(max: 100)]
    public StoreSetSupplyChannelsActionSupplyChannels $supplyChannels;
}
