<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\ProductSelections\KeyKey\Products;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $expand;

    #[Format('int32'), Range(min: 0, max: 500)]
    public int $limit;

    #[Format('int32'), Range(max: 10000)]
    public int $offset;

    public Strings $sort;

    public Strings $where;

    public bool $withTotal;
}
