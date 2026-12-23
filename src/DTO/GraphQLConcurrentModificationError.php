<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLConcurrentModificationError extends DTO
{
    #[Required]
    public string $code;

    public int $currentVersion;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
