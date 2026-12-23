<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MyLineItemDraft;
use \TypedArray\TypedCollection;

final class MyCartDraftLineItems extends TypedCollection
{
    protected MyLineItemDraft $type;
}
