<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ReturnInfo;
use \TypedArray\TypedCollection;

final class ReturnInfoSetMessagePayloadReturnInfo extends TypedCollection
{
    protected ReturnInfo $type;
}
