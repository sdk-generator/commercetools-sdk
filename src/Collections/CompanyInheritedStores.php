<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\StoreKeyReference;
use \TypedArray\TypedCollection;

final class CompanyInheritedStores extends TypedCollection
{
    protected StoreKeyReference $type;
}
