<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class VersionQuery extends QueryParams
{
    #[Required]
    public int $version;
}
