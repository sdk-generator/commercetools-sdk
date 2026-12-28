<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ProductDiscounts\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Strings $expand;
}
