<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ExtensionReference;
use \TypedArray\TypedCollection;

final class ExtensionDependencies extends TypedCollection
{
    protected ExtensionReference $type;
}
