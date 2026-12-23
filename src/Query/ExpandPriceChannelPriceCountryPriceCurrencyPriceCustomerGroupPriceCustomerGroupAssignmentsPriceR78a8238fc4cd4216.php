<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceR78a8238fc4cd4216 extends QueryParams
{
    public Strings $expand;

    public string $priceChannel;

    #[Pattern('^[A-Z]{2}$')]
    public string $priceCountry;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $priceCurrency;

    public string $priceCustomerGroup;

    public Strings $priceCustomerGroupAssignments;

    public string $priceRecurrencePolicy;

    #[Required]
    public int $version;
}
