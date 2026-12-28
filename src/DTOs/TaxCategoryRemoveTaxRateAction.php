<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxCategoryRemoveTaxRateAction extends DTO
{
    #[Required]
    public string $action;

    public string $taxRateId;

    public string $taxRateKey;
}
