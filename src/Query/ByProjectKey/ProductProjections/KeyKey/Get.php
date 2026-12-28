<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ProductProjections\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $expand;

    #[Wire('filter[attributes]')]
    public Strings $filterAttributes;

    public Strings $localeProjection;

    public string $priceChannel;

    #[Pattern('^[A-Z]{2}$')]
    public string $priceCountry;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $priceCurrency;

    public string $priceCustomerGroup;

    public Strings $priceCustomerGroupAssignments;

    public string $priceRecurrencePolicy;

    public bool $staged;

    public string $storeProjection;
}
