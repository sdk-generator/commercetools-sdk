<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ShippingDraft;
use \TypedArray\TypedCollection;

final class CartDraftShipping extends TypedCollection
{
    protected ShippingDraft $type;
}
