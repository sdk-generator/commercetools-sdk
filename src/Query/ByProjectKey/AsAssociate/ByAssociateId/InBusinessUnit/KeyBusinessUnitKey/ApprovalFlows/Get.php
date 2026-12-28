<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalFlows;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('/^var[.][a-zA-Z0-9]+$/')]
    public Strings $VarAZAZ09;

    public Strings $expand;

    #[Format('int32'), Range(min: 0, max: 500)]
    public int $limit;

    #[Format('int32'), Range(max: 10000)]
    public int $offset;

    public Strings $sort;

    public Strings $where;

    public bool $withTotal;
}
