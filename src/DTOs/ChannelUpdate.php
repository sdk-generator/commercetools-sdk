<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChannelUpdate extends DTO
{
    #[Required]
    public ChannelUpdateActions $actions;

    #[Required]
    public int $version;
}
