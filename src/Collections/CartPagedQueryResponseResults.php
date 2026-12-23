<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Cart;
use \TypedArray\TypedCollection;

final class CartPagedQueryResponseResults extends TypedCollection
{
    protected Cart $type;
}
