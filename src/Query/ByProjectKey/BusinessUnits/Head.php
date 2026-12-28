<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\BusinessUnits;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Head extends QueryParams
{
    public Strings $where;
}
