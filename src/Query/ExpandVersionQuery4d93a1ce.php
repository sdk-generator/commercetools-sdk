<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ExpandVersionQuery4d93a1ce extends QueryParams
{
    public Strings $expand;

    #[Required]
    public int $version;
}
