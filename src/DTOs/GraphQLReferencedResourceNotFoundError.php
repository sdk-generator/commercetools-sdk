<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLReferencedResourceNotFoundError extends DTO
{
    #[Required]
    public string $code;

    public string $id;

    public string $key;

    #[Required]
    public ReferenceTypeId $typeId;
}
