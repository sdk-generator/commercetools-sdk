<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Variants;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Head extends QueryParams
{
    #[Required]
    public Strings $where;
}
