<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\LineItemDraft;
use \TypedArray\TypedCollection;

final class CartDraftLineItems extends TypedCollection
{
    protected LineItemDraft $type;
}
