<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReviewReference extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public ReferenceTypeId $typeId;

    public Review $obj;
}
