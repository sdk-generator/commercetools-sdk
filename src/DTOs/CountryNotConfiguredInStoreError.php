<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CountryNotConfiguredInStoreError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required]
    public Strings $storeCountries;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
