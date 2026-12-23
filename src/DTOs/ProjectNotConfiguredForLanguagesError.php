<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ProjectNotConfiguredForLanguagesError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public Strings $languages;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
