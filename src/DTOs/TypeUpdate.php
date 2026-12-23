<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TypeUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TypeUpdate extends DTO
{
    #[Required]
    public TypeUpdateActions $actions;

    #[Required]
    public int $version;
}
