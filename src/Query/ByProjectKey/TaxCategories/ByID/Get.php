<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\TaxCategories\ByID;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $expand;
}
