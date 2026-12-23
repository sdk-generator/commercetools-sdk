<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\GraphQLErrorLocation;
use \TypedArray\TypedCollection;

final class GraphQLErrorLocations extends TypedCollection
{
    protected GraphQLErrorLocation $type;
}
