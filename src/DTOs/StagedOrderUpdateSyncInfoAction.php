<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderUpdateSyncInfoAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ChannelResourceIdentifier $channel;

    public string $externalId;

    public string $syncedAt;
}
