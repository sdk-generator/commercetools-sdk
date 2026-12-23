<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ReferenceExistsError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public ReferenceTypeId $referencedBy;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
