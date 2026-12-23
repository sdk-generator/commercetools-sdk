<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomLineItemDraft;
use \TypedArray\TypedCollection;

final class CartDraftCustomLineItems extends TypedCollection
{
    protected CustomLineItemDraft $type;
}
