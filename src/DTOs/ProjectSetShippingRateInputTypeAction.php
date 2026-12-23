<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\ShippingRateInputType\{Option2, Option3};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProjectSetShippingRateInputTypeAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['CartClassification' => CartClassificationType::class, 'CartScore' => Option2::class, 'CartValue' => Option3::class])]
    public CartClassificationType|Option2|Option3 $shippingRateInputType;
}
