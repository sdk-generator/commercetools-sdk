<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderLineItemDistributionChannelSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ChannelReference $distributionChannel;

    #[Required]
    public string $lineItemId;

    public string $lineItemKey;
}
