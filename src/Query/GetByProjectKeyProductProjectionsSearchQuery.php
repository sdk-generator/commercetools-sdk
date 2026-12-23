<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetByProjectKeyProductProjectionsSearchQuery extends QueryParams
{
    #[Wire('/text\\.[a-z]{2}(-[A-Z]{2})?/')]
    public Strings $TextAZ2AZ2;

    public Strings $expand;

    public Strings $facet;

    public Strings $filter;

    #[Wire('filter.facets')]
    public Strings $filterFacets;

    #[Wire('filter.query')]
    public Strings $filterQuery;

    public bool $fuzzy;

    #[Format('int32'), Range(min: 0, max: 2)]
    public int $fuzzyLevel;

    #[Format('int32'), Range(min: 0, max: 500)]
    public int $limit;

    public Strings $localeProjection;

    public bool $markMatchingVariants;

    #[Format('int32'), Range(min: 0, max: 10000)]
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

    public string $storeProjection;
}
