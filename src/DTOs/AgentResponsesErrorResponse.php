<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ErrorObjectArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesErrorResponse extends DTO
{
    #[Required, Length(min: 1)]
    public ErrorObjectArray $errors;

    #[Required]
    public string $message;

    #[Required]
    public int $statusCode;

    public string $threadId;
}
