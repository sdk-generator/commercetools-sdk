<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class VarAZAZ09ExpandFilterAttributesLimitLocaleProjectionOffsetPriceChannelPriceCountryPriceCurrencyP85b0fb9cf265e166 extends QueryParams
{
    #[Wire('/^var[.][a-zA-Z0-9]+$/')]
    public Strings $VarAZAZ09;

    public Strings $expand;

    #[Wire('filter[attributes]')]
    public Strings $filterAttributes;

    #[Format('int32'), Range(min: 0, max: 500)]
    public int $limit;

    public Strings $localeProjection;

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

    public bool $staged;

    public Strings $where;

    public bool $withTotal;
}
