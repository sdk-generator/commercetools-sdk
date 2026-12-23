<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\TaxRateDraft;
use \TypedArray\TypedCollection;

final class TaxCategoryDraftRates extends TypedCollection
{
    protected TaxRateDraft $type;
}
