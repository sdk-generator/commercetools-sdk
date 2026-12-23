<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceCustomFieldsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomFields $customField;

    public string $oldTypeId;

    #[Required]
    public string $priceId;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
