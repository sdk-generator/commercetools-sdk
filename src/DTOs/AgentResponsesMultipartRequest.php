<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AgentResponsesMultipartRequestFiles;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesMultipartRequest extends DTO
{
    #[Items(min: 1, max: 3)]
    public AgentResponsesMultipartRequestFiles $files;

    #[Required]
    public AgentResponsesPayload $payload;
}
