<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('filter[attributes]'), Required]
    public Strings $filterAttributes;

    #[Wire('filter[supplyChannels]')]
    public Strings $filterSupplyChannels;

    public Strings $localeProjection;

    public bool $staged;
}
