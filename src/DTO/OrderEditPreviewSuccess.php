<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\OrderEditPreviewSuccessMessagePayloads;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditPreviewSuccess extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public OrderEditPreviewSuccessMessagePayloads $messagePayloads;

    #[Required]
    public Order $preview;
}
