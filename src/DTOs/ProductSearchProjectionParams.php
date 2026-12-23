<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class ProductSearchProjectionParams extends DTO
{
    public Strings $expand;

    public Strings $localeProjection;

    public string $priceChannel;

    #[Pattern('^[A-Z]{2}$')]
    public string $priceCountry;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $priceCurrency;

    public string $priceCustomerGroup;

    public Strings $priceCustomerGroupAssignments;

    public bool $staged;

    public string $storeProjection;
}
