<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ProductDiscounts\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public Strings $expand;

    #[Required]
    public int $version;
}
