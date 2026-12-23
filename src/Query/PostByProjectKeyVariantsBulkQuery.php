<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Enums\ByProjectKey\Variants\Bulk\Post\QueryVersionControl;
use \SDKRuntime\Request\QueryParams;

final class PostByProjectKeyVariantsBulkQuery extends QueryParams
{
    public QueryVersionControl $versionControl;
}
