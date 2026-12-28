<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $expand;
}
