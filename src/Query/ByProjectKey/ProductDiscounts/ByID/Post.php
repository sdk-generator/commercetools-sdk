<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ProductDiscounts\ByID;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Strings $expand;
}
