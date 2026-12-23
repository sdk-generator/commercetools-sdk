<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreSetCountriesActionCountries;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreSetCountriesAction extends DTO
{
    #[Required]
    public string $action;

    public StoreSetCountriesActionCountries $countries;
}
