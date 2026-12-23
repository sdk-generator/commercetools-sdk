<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetByProjectKeyProductProjectionsSuggestQuery extends QueryParams
{
    #[Wire('/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/')]
    public Strings $SearchKeywordsAZ2AZ2;

    public bool $fuzzy;

    #[Format('int32'), Range(max: 100)]
    public int $limit;

    public bool $staged;
}
