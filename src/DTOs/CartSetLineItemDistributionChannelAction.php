<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetLineItemDistributionChannelAction extends DTO
{
    #[Required]
    public string $action;

    public ChannelResourceIdentifier $distributionChannel;

    public string $lineItemId;

    public string $lineItemKey;
}
