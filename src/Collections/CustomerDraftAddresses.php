<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\BaseAddress;
use \TypedArray\TypedCollection;

final class CustomerDraftAddresses extends TypedCollection
{
    protected BaseAddress $type;
}
