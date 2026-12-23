<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ConcurrentModificationError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public int $currentVersion;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
