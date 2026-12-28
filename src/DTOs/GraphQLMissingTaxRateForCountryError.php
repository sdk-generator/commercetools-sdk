<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLMissingTaxRateForCountryError extends DTO
{
    #[Required]
    public string $code;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $state;

    #[Required]
    public string $taxCategoryId;
}
