<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Payments\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Strings $expand;
}
