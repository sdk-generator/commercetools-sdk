<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTypeChangeAttributeOrderActionAttributes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTypeChangeAttributeOrderAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ProductTypeChangeAttributeOrderActionAttributes $attributes;
}
