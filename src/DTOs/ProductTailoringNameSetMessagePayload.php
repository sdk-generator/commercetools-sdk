<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringNameSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public LocalizedString $name;

    public LocalizedString $oldName;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public StoreKeyReference $store;
}
