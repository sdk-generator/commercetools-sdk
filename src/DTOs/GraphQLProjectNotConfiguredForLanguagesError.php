<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLProjectNotConfiguredForLanguagesError extends DTO
{
    #[Required]
    public string $code;

    public Strings $languages;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
