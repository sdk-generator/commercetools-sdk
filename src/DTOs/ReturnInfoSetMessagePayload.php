<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnInfoSetMessagePayloadReturnInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReturnInfoSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ReturnInfoSetMessagePayloadReturnInfo $returnInfo;
}
