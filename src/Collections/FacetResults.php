<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{FilteredFacetResult, RangeFacetResult, TermFacetResult};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedMap;

final class FacetResults extends TypedMap
{
    #[Discriminator('type', ['filter' => FilteredFacetResult::class, 'range' => RangeFacetResult::class, 'terms' => TermFacetResult::class])]
    protected FilteredFacetResult|RangeFacetResult|TermFacetResult $type;
}
