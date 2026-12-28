<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreCountryArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreCountriesChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public StoreCountryArray $addedCountries;

    public StoreCountryArray $removedCountries;
}
