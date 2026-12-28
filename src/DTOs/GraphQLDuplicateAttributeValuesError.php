<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLDuplicateAttributeValuesError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public AttributeArray $attributes;
}
