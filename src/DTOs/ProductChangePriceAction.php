<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductChangePriceAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public PriceDraft $price;

    #[Required]
    public string $priceId;

    public bool $staged;
}
