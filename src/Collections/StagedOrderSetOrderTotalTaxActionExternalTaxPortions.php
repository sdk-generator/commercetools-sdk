<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\TaxPortionDraft;
use \TypedArray\TypedCollection;

final class StagedOrderSetOrderTotalTaxActionExternalTaxPortions extends TypedCollection
{
    protected TaxPortionDraft $type;
}
