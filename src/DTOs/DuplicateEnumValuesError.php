<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class DuplicateEnumValuesError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public Strings $duplicates;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
