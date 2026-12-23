<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomFields;
use \TypedArray\TypedCollection;

final class PaymentInterfaceInteractions extends TypedCollection
{
    protected CustomFields $type;
}
