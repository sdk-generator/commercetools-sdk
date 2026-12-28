<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Variants\Bulk;

use \CommercetoolsSDK\Enums\ByProjectKey\Variants\Bulk\Post\QueryVersionControl;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public QueryVersionControl $versionControl;
}
