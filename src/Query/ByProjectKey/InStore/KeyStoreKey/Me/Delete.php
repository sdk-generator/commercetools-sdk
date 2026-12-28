<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Me;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public int $version;
}
