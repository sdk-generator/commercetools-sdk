<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class CartIdExpandQuery extends QueryParams
{
    #[Required]
    public string $cartId;

    public Strings $expand;
}
