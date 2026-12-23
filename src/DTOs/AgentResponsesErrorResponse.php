<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AgentResponsesErrorResponseErrors;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesErrorResponse extends DTO
{
    #[Required, Items(min: 1)]
    public AgentResponsesErrorResponseErrors $errors;

    #[Required]
    public string $message;

    #[Required]
    public int $statusCode;

    public string $threadId;
}
