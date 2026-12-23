<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProjectSetShippingRateInputTypeAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['CartClassification' => CartClassificationType::class, 'CartScore' => CartScoreType::class, 'CartValue' => CartValueType::class])]
    public CartClassificationType|CartScoreType|CartValueType $shippingRateInputType;
}
