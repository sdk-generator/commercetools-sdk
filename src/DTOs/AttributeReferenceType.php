<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AttributeReferenceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeReferenceType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public AttributeReferenceTypeId $referenceTypeId;
}
