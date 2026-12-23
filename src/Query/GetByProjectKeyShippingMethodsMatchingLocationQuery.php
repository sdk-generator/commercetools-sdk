<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class GetByProjectKeyShippingMethodsMatchingLocationQuery extends QueryParams
{
    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $currency;

    public Strings $expand;

    public Strings $sort;

    public string $state;
}
