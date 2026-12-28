<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AgentResponsesMultipartRequest\Files;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesMultipartRequest extends DTO
{
    #[Length(min: 1, max: 3)]
    public Files $files;

    #[Required]
    public AgentResponsesPayload $payload;
}
