<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\GraphQLErrorLocation;
use \TypedArray\TypedCollection;

final class GraphQLErrorLocations extends TypedCollection
{
    protected GraphQLErrorLocation $type;
}
