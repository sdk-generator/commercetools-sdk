<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTypeChangePlainEnumValueOrderActionValues;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductTypeChangePlainEnumValueOrderAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $attributeName;

    #[Required]
    public ProductTypeChangePlainEnumValueOrderActionValues $values;
}
