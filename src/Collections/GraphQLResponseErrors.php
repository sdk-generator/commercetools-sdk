<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\GraphQLError;
use \TypedArray\TypedCollection;

final class GraphQLResponseErrors extends TypedCollection
{
    protected GraphQLError $type;
}
