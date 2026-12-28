<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Me\ShoppingLists;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Head extends QueryParams
{
    public Strings $where;
}
