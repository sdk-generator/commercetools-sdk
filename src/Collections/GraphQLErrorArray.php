<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\GraphQLError;
use \TypedArray\TypedCollection;

final class GraphQLErrorArray extends TypedCollection
{
    protected GraphQLError $type;
}
