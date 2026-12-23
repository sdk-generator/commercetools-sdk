<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class CartIdQuery extends QueryParams
{
    #[Required]
    public string $cartId;
}
