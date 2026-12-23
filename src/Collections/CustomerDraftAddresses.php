<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\BaseAddress;
use \TypedArray\TypedCollection;

final class CustomerDraftAddresses extends TypedCollection
{
    protected BaseAddress $type;
}
