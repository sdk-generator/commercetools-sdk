<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleKeyReference extends DTO
{
    #[Required]
    public string $key;

    #[Required]
    public ReferenceTypeId $typeId;
}
