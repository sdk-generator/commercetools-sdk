<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class HeadByProjectKeyVariantsQuery extends QueryParams
{
    #[Required]
    public Strings $where;
}
