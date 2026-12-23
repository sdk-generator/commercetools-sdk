<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ExtensionError;
use \TypedArray\TypedCollection;

final class GraphQLExtensionBadResponseErrorExtensionErrors extends TypedCollection
{
    protected ExtensionError $type;
}
