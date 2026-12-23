<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\TaxRateDraft;
use \TypedArray\TypedCollection;

final class TaxCategoryDraftRates extends TypedCollection
{
    protected TaxRateDraft $type;
}
