<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLReferencedResourceNotFoundError extends DTO
{
    #[Required]
    public string $code;

    public string $id;

    public string $key;

    #[Required]
    public ReferenceTypeId $typeId;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
