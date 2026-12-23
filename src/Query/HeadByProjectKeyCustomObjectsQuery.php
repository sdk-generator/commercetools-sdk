<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class HeadByProjectKeyCustomObjectsQuery extends QueryParams
{
    public Strings $where;
}
