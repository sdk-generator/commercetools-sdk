<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\LineItemDraft;
use \TypedArray\TypedCollection;

final class CartDraftLineItems extends TypedCollection
{
    protected LineItemDraft $type;
}
