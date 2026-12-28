<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public Strings $expand;

    #[Required]
    public int $version;
}
