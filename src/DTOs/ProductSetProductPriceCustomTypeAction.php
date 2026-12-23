<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSetProductPriceCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public FieldContainer $fields;

    #[Required]
    public string $priceId;

    public bool $staged;

    public TypeResourceIdentifier $type;
}
