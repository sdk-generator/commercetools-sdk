<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ShippingMethods\MatchingCartLocation;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $cartId;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public Strings $expand;

    public string $state;
}
