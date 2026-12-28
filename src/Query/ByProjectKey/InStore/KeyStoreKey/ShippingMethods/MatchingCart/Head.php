<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Head extends QueryParams
{
    #[Required]
    public string $cartId;
}
