<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Enums\VersionControl;
use \SDKRuntime\Request\QueryParams;

final class PostByProjectKeyVariantsBulkQuery extends QueryParams
{
    public VersionControl $versionControl;
}
