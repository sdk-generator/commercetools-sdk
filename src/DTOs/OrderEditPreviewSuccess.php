<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditPreviewSuccess\MessagePayloads;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditPreviewSuccess extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public MessagePayloads $messagePayloads;

    #[Required]
    public Order $preview;
}
