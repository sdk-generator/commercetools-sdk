<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLCountryNotConfiguredInStoreError extends DTO
{
    #[Required]
    public string $code;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required]
    public Strings $storeCountries;
}
