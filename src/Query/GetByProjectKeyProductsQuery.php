<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetByProjectKeyProductsQuery extends QueryParams
{
    #[Wire('/^var[.][a-zA-Z0-9]+$/')]
    public Strings $VarAZAZ09;

    public Strings $expand;

    #[Format('int32'), Range(min: 0, max: 500)]
    public int $limit;

    #[Format('int32'), Range(max: 10000)]
    public int $offset;

    public string $priceChannel;

    #[Pattern('^[A-Z]{2}$')]
    public string $priceCountry;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $priceCurrency;

    public string $priceCustomerGroup;

    public Strings $priceCustomerGroupAssignments;

    public string $priceRecurrencePolicy;

    public Strings $sort;

    public Strings $where;

    public bool $withTotal;
}
