<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartClassificationTypeValues;
use \CommercetoolsSDK\Enums\ShippingRateTierType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartClassificationType extends DTO
{
    #[Required]
    public ShippingRateTierType $type;

    #[Required]
    public CartClassificationTypeValues $values;
}
