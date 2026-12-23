<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncInfo extends DTO
{
    #[Required]
    public ChannelReference $channel;

    public string $externalId;

    #[Required]
    public string $syncedAt;
}
