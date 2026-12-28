<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeDefinitionArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTypeChangeAttributeOrderAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AttributeDefinitionArray $attributes;
}
