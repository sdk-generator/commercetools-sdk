<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomFieldsDraft;
use \TypedArray\TypedCollection;

final class PaymentDraftInterfaceInteractions extends TypedCollection
{
    protected CustomFieldsDraft $type;
}
