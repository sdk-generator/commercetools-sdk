<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLProductAssignmentMissingError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public ProductReference $product;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
