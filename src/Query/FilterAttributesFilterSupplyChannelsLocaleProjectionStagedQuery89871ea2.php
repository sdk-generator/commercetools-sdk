<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery89871ea2 extends QueryParams
{
    #[Wire('filter[attributes]'), Required]
    public Strings $filterAttributes;

    #[Wire('filter[supplyChannels]')]
    public Strings $filterSupplyChannels;

    public Strings $localeProjection;

    public bool $staged;
}
