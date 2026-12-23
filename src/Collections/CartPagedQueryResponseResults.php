<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Cart;
use \TypedArray\TypedCollection;

final class CartPagedQueryResponseResults extends TypedCollection
{
    protected Cart $type;
}
