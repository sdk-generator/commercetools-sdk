<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MissingTaxRateForCountryError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $state;

    #[Required]
    public string $taxCategoryId;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
