<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TypeReference extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public ReferenceTypeId $typeId;

    public Type $obj;
}
