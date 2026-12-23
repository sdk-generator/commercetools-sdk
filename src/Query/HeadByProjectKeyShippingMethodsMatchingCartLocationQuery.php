<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class HeadByProjectKeyShippingMethodsMatchingCartLocationQuery extends QueryParams
{
    #[Required]
    public string $cartId;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $state;
}
