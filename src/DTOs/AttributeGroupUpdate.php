<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeGroupUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeGroupUpdate extends DTO
{
    #[Required]
    public AttributeGroupUpdateActions $actions;

    #[Required]
    public int $version;
}
