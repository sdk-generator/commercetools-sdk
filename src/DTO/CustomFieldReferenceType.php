<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\CustomFieldReferenceValue;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomFieldReferenceType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public CustomFieldReferenceValue $referenceTypeId;
}
